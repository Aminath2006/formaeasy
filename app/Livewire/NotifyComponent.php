<?php

namespace App\Livewire;

use Livewire\Component;

class NotifyComponent extends Component
{
    protected $listeners = ['notify'];

    public function notify($message, $type = 'success', $duration = 3000)
    {
        // Utilisez Laravel Notify pour afficher le message
        notify()->{$type}($message)->duration($duration);
    }

    public function render()
    {
        return view('livewire.notify-component');
    }
}


