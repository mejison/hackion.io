<?php

namespace App\Livewire\Frontend\Modules;

use Livewire\Component;

class ModuleLessons extends Component
{
    public $module;

    public $currentSection;

    public function render()
    {
        $isSubscribed = auth()->user() ? auth()->user()->subscribed() : false;

        $sections = $this->module
            ->sections()
            ->with('activeLessons')
            ->get();

        return view('livewire.frontend.modules.module-lessons', compact('isSubscribed', 'sections'));
    }

    public function startLesson($lesson, $preview = false)
    {
        return redirect()->route('lessons.show'.($preview ? '.preview' : ''), ['slug' => $lesson['slug']]);
    }
}
