<?php

namespace App\Actions\User;

use App\Models\User;
use Illuminate\Support\Facades\Storage;

class DeleteAccount
{
    /**
     * Delete user account and related records from database
     */
    public function handle(User $user): void
    {
        $user->favorites()->delete();
        $user->completedLessons()->delete();
        $user->laboratoryInstances()->delete();
        $user->modulesProgress()->delete();
        $user->coursesProgress()->delete();
        $user->courseReviews()->delete();

        $admin = User::query()
            ->whereHas('roles', function ($query) {
                return $query->where('name', 'admin');
            })
            ->first();

        /**
         * It's related to dummy data only(module has author_id column).
         * If there are modules created by current user then re-assign modules to admin user
         */
        if ($user->modules()->count()) {
            $user->modules()->update([
                'author_id' => $admin->id,
            ]);
        }

        /**
         * It's related to dummy data only(course has author_id column).
         * If there are courses created by current user then re-assign courses to admin user
         */
        if ($user->courses()->count()) {
            $user->courses()->update([
                'author_id' => $admin->id,
            ]);
        }

        if ($user->photo) {
            if (Storage::exists($user->photo)) {
                Storage::delete($user->photo);
            }
        }

        $user->forceDelete();
    }
}
