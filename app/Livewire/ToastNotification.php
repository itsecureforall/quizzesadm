<?php

namespace App\Livewire;

use Livewire\Component;

class ToastNotification extends Component
{
    public $messages = [];
    public $location = 'bottom-right';

    protected $listeners = ['notify' => 'addMessage'];

    public function addMessage($message)
    {
        //dd($message);
        $message['id'] = uniqid();
        $this->messages[] = $message;
        $this->dispatch('alertAdded'); // Emit an event for Alpine.js to listen to
    }

    public function removeMessage($messageId)
    {
        $this->messages = array_filter($this->messages, function ($msg) use ($messageId) {
            return $msg['id'] !== $messageId;
        });
    }

    public function render()
    {
        return view('livewire.toast-notification');
    }
}
