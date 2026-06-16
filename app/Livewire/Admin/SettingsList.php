<?php

namespace App\Livewire\Admin;

use Illuminate\Support\Facades\Artisan;
use Livewire\Component;
use Livewire\WithPagination;

class SettingsList extends Component
{
    use WithPagination;

    public $envContent;

    public $saved;

    public function mount()
    {
        $this->envContent = file_get_contents(base_path('.env.api'));
    }

    public function saveSettings()
    {
        file_put_contents(base_path('.env.api'), $this->envContent);
        Artisan::call('optimize');
        $this->saved = true;
    }

    public function render()
    {
        return view('livewire.admin.settings-list');
    }
}
