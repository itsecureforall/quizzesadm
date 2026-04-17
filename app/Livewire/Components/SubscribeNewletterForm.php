<?php

namespace App\Livewire\Components;

use App\Models\Customer;
use Livewire\Component;
use Throwable;

class SubscribeNewletterForm extends Component
{
    public $email = null;

    public function subscribe()
    {
        $this->validate([
            'email'                => 'required|email',
        ],
            [
                'email.required' => 'Entrez une adresse e-mail valide',
            ],
            [
                'email'=> 'email',
            ]
        );

        try {

            Customer::firstOrCreate(
                [
                    'email'=> $this->email,
                ],
                [
                    'email'=> $this->email,
                    'isSubscribed'=> 1,
                ]);

            noty()->closeWith(['click', 'button'])->addSuccess('Votre inscription est confirmée, et nous sommes impatients de partager avec vous les dernières actualités');

            $this->reset();

        }catch(Throwable $e){
            report($e);
            $this->dispatchBrowserEvent('alert',[
                'type'=>'error',
                'message'=> $e->getMessage()
            ]);
        }
    }


    public function render()
    {
        return view('livewire.components.subscribe-newletter-form');
    }
}
