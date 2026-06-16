<?php

namespace App\Models;

use App\Contracts\Favoriteable;
use App\Events\Completed\CourseCompleted;
use App\Events\Completed\ModuleCompleted;
use BeyondCode\Comments\Contracts\Commentator;
use Creativeorange\Gravatar\Facades\Gravatar;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;
use Overtrue\LaravelFavorite\Traits\Favoriter;
use Spatie\Permission\Traits\HasRoles;
use Stripe\StripeClient;
use Stripe\Subscription;

/**
 * @property string $first_name
 * @property string $last_name
 * @property string $username
 * @property string $email
 * @property string $password
 * @property string $profile_img_type
 * @property string $photo
 * @property ?bool $is_private
 * @property ?bool $allow_email_notifications
 * @property ?bool $allow_mentions
 * @property ?string $payment_method
 * @property ?string $stripe_customer_id
 * @property ?string $subscription_id
 * @property ?string $smallAvatar
 * @property-read int $level
 * @property-read int $pointsToNextLevel
 * @property-read int $pointsToNextLevelProgress
 * @property int $points
 * @property int $courses_progress_count
 * @property int $modules_progress_count
 * @property ?string $locale
 */
class User extends Authenticatable implements Commentator, MustVerifyEmail
{
    use Favoriter, HasApiTokens, HasFactory, HasRoles, Notifiable, SoftDeletes, TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'username',
        'email',
        'password',
        'photo',
        'profile_img_type',
        'is_private',
        'allow_email_notifications',
        'allow_mentions',
        'stripe_customer_id',
        'subscription_id',
        'points',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'two_factor_confirmed_at',
    ];

    private $favourites = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public static function findBySubscriptionId($subscriptionId): User
    {
        return static::query()
            ->where('subscription_id', $subscriptionId)
            ->first();
    }

    /**
     * Check if a comment for a specific model needs to be approved.
     *
     * @param  mixed  $model
     */
    public function needsCommentApproval($model): bool
    {
        return false;
    }

    public function completedLessons(): HasMany
    {
        return $this->hasMany(CompletedLesson::class);
    }

    public function modulesProgress(): HasMany
    {
        return $this->hasMany(ModuleProgress::class);
    }

    public function coursesProgress(): HasMany
    {
        return $this->hasMany(CourseProgress::class);
    }

    public function canceledSubscriptions(): HasMany
    {
        return $this->hasMany(CanceledSubscription::class);
    }

    public function laboratoryInstances(): HasMany
    {
        return $this->hasMany(LaboratoryInstance::class);
    }

    public function solvedLaboratoryInstances(): HasMany
    {
        return $this->hasMany(LaboratoryInstance::class)
            ->where('root_flag_solved', true)
            ->where('user_flag_solved', true);
    }

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class, 'author_id', 'id');
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class, 'author_id', 'id');
    }

    public function getNameAttribute(): string
    {
        return implode(' ', [$this->first_name, $this->last_name]);
    }

    public function defaultAvatar(): string
    {
        return 'https://ui-avatars.com/api/name='.$this->username.'&background=d2d2d2&color=282840&size=128';
    }

    public function getSmallAvatarAttribute(): string
    {
        return match ($this->profile_img_type) {
            'gravatar' => Gravatar::get($this->email),
            'uploaded' => Storage::url($this->photo ?? ''),
            default => $this->defaultAvatar(),
        };
    }

    public function lessonCompleted(Lesson $lesson): bool
    {
        return $this->completedLessons()
            ->where('lesson_id', $lesson->id)
            ->exists();
    }

    public function subscribed(): bool
    {
        return !empty($this->subscription_id);
    }

    public function reCalculateModuleProgress(Module $module): void
    {
        $completedLessonsCount = $this->completedLessons()
            ->whereHas('lesson', function ($query) use ($module) {
                return $query->where('module_id', $module->id);
            })
            ->count();
        $lessonsCount = $module->activeLessons()->count();
        $progress = $lessonsCount > 0
            ? round(100 * $completedLessonsCount / $lessonsCount)
            : 0;

        $moduleProgress = $this->modulesProgress()
            ->where('module_id', $module->id)
            ->firstOrNew([
                'module_id' => $module->id,
            ]);

        $moduleProgress->completed_lessons = $completedLessonsCount;
        $moduleProgress->lessons_count = $lessonsCount;
        $moduleProgress->progress = $progress;
        $moduleProgress->save();

        if ($progress == 100) {
            event(new ModuleCompleted(auth()->user(), $module));
        }
    }

    public function reCalculateCourseProgress(Course $course): void
    {
        $completedModulesCount = $this->modulesProgress()
            ->whereHas('module', function ($query) use ($course) {
                return $query->where('course_id', $course->id);
            })
            ->where('progress', 100)
            ->count();
        $modulesCount = $course->activeModules()->count();
        $progress = $modulesCount > 0
            ? round(100 * $completedModulesCount / $modulesCount)
            : 0;

        /** @var CourseProgress $courseProgress */
        $courseProgress = $this->coursesProgress()
            ->where('course_id', $course->id)
            ->firstOrNew([
                'course_id' => $course->id,
            ]);

        $courseProgress->completed_modules = $completedModulesCount;
        $courseProgress->modules_count = $modulesCount;
        $courseProgress->progress = $progress;
        $courseProgress->save();

        if ($progress == 100) {
            $user = $courseProgress->user;
            $course = $courseProgress->course;
            $user->points += $course->points;
            $user->save();

            event(new CourseCompleted(auth()->user(), $course));
        }
    }

    public function courseProgress(Course $course): ?CourseProgress
    {
        return $this
            ->coursesProgress()
            ->where('course_id', $course->id)
            ->firstOrNew();
    }

    public function moduleProgress(Module $module): ?ModuleProgress
    {
        return $this
            ->modulesProgress()
            ->where('module_id', $module->id)
            ->firstOrNew();
    }

    public function courseReviews(): HasMany
    {
        return $this->hasMany(CourseReview::class, 'user_id');
    }

    public function getLevelAttribute()
    {
        return floor($this->points / config('constants.level_points'));
    }

    public function getPointsToNextLevelAttribute()
    {
        return ($this->level + 1) * config('constants.level_points') - $this->points;
    }

    public function getPointsToNextLevelProgressAttribute()
    {
        return 100 * round(1 - ($this->pointsToNextLevel / config('constants.level_points')), 2);
    }

    public function scopeForRanking(Builder $builder): Builder
    {
        return $builder
            ->orderByDesc('points')
            ->withCount([
                'coursesProgress as solved_courses_count' => function ($query) {
                    return $query->where('progress', 100);
                },
                'modulesProgress as solved_modules_count' => function ($query) {
                    return $query->where('progress', 100);
                },
                'solvedLaboratoryInstances as solved_laboratories_count',
            ]);
    }

    public function favourited(Favoriteable $object): bool
    {
        if (!isset($this->favourites[$object->getMorphClass()])) {
            $this->favourites[$object->getMorphClass()] = $object->favorites()
                ->where('favoriteable_type', $object->getMorphClass())
                ->where(config('favorite.user_foreign_key'), $this->getKey())
                ->pluck('favoriteable_id');
        }

        if (empty($this->favourites[$object->getMorphClass()])) {
            return false;
        }

        return $this->favourites[$object->getMorphClass()]->contains($object->id);
    }

    public function getUnreadNotificationsTopBar()
    {
        return $this->notifications()
            ->where('type', "App\Notifications\User\Notification")
            ->where('read_at', null);
    }

    public function getUnreadNotificationsFromAdmin()
    {
        return $this->notifications()
            ->where('type', "App\Notifications\User\AdminNotification")
            ->where('read_at', null);
    }

    /**
     * Retrieve Stripe subscription
     *
     * @return Subscription|null
     * @throws \Stripe\Exception\ApiErrorException
     */
    public function getSubscriptionAttribute(): ?Subscription
    {
        if (!$this->subscription_id) {
            return null;
        }

        $stripeClient = resolve(StripeClient::class);

        return $stripeClient->subscriptions->retrieve($this->subscription_id);
    }
}
