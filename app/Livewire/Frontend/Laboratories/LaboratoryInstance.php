<?php

namespace App\Livewire\Frontend\Laboratories;

use App\Actions\Laboratory\CreateInstance;
use App\Actions\Laboratory\DestroyInstance;
use App\Actions\Laboratory\ResetInstance;
use App\Events\Completed\LaboratoryCompleted;
use App\Models\Laboratory;
use Illuminate\Contracts\Foundation\Application as ApplicationAlias;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Livewire\Component;
use Livewire\Features\SupportRedirects\Redirector;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaboratoryInstance extends Component
{
    public Laboratory $laboratory;

    public $instance;

    public $mode = 'standard';

    public $userFlag;

    public $rootFlag;

    public $questions;

    public $answer;

    public $disabled = false;

    protected $listeners = [
        'instance-refreshed' => 'instanceRefreshed',
        'instance-stopped' => 'instanceStopped',
    ];

    public function mount(): void
    {
        $this->instance = $this->laboratory->instances()
            ->where('user_id', auth()->id())
            ->active()
            ->first();
        $this->questions = $this->laboratory->questions;
    }

    /**
     * @throws \Exception
     */
    public function create(): StreamedResponse|Redirector
    {
        $isSubscribed = auth()->user() ? auth()->user()->subscribed() : false;
        if (!$isSubscribed) {
            return redirect()->route('account.billing', ['requires_subscription' => 'true']);
        }

        $userLaboratoryInstances = auth()->user()->laboratoryInstances()->count();
        if ($userLaboratoryInstances) {
            $this->dispatch('alert',
                ['type' => 'danger', 'title' => __('Oops!'), 'message' => __('messages.already_running_instance')]);

            return false;
        }

        if ($this->instance) {
            $this->addError('createError', __('messages.already_running_instance'));
        }

        [$this->instance, $connection] = (new CreateInstance())(
            laboratory: $this->laboratory,
            student: auth()->user()
        );

        $this->dispatch('instance-created', $this->instance->id);

        return response()->streamDownload(function () use ($connection) {
            echo $connection;
        }, 'client.ovpn');
    }

    public function refresh(): StreamedResponse
    {
        [$this->instance, $connection] = (new ResetInstance())(
            instance: $this->instance
        );

        $this->dispatch('instance-refreshed');

        return response()->streamDownload(function () use ($connection) {
            echo $connection;
        }, 'client.ovpn');
    }

    public function stop(): void
    {
        (new DestroyInstance())($this->instance);

        $this->instance = null;

        $this->resetErrorBag('createError');
        $this->dispatch('instance-stopped');
    }

    public function submitUserFlag()
    {
        $this->validate([
            'userFlag' => 'required',
        ]);

        if ($this->userFlag !== $this->instance->usertxt_flag) {
            $this->addError('userFlag', 'Provided flag value is not correct');

            return;
        }

        $this->instance->user_flag_solved = true;
        $this->instance->save();

        if ($this->instance->solved()) {
            $this->solveLaboratory();
        }
    }

    public function submitRootFlag()
    {
        $this->validate([
            'rootFlag' => 'required',
        ]);

        if ($this->rootFlag !== $this->instance->roottxt_flag) {
            $this->addError('rootFlag', 'Provided flag value is not correct');

            return;
        }

        $this->instance->root_flag_solved = true;
        $this->instance->save();

        if ($this->instance->solved()) {
            $this->solveLaboratory();
        }
    }

    public function answerTask($questionId)
    {
        $question = $this->laboratory->questions()->findOrFail($questionId);
        $this->validate([
            'answer' => 'required',
        ]);

        if (!in_array($this->answer, $question->answers)) {
            $this->addError('answer', __('messages.answer_is_not_correct'));

            return;
        }

        $userAnswers = [];
        if (!empty($this->instance)) {
            $userAnswers = $this->instance->guided_answers ?? [];
        }

        $userAnswers[$questionId] = $this->answer;

        $this->instance->update(['guided_answers' => $userAnswers]);

        $this->answer = '';
        $this->resetErrorBag('answer');

        if (count($userAnswers) === $this->laboratory->questions()->count()) {
            $this->instance->user_flag_solved = true;
            $this->instance->root_flag_solved = true;
            $this->instance->guided_answers = $userAnswers;
            $this->instance->save();

            $this->solveLaboratory();
        }
    }

    public function instanceRefreshed()
    {
        if ($this->instance) {
            $this->instance->fresh();
        }
    }

    public function instanceStopped()
    {
        if ($this->instance) {
            $this->instance = null;
        }
    }

    public function render(): View|Application|Factory|ApplicationAlias
    {
        $userAnswers = [];
        if (!empty($this->instance)) {
            $userAnswers = $this->instance->guided_answers ?? [];
        }

        $isLocked = function ($question, $index) use ($userAnswers) {
            return $index > count($userAnswers);
        };

        $isAnswered = function ($question, $index) use ($userAnswers) {
            return isset($userAnswers[$question->id]);
        };

        return view('livewire.frontend.laboratories.laboratory-instance', compact('isLocked', 'isAnswered'));
    }

    private function solveLaboratory()
    {
        $this->instance->update(['vm_stopped' => true]);
        $this->instance->laboratory->increment('resolutions');

        $user = $this->instance->user;
        $user->points += $this->instance->laboratory->points;
        $user->save();

        $this->dispatch('instance-stopped');

        event(new LaboratoryCompleted($user, $this->instance->laboratory));
    }
}
