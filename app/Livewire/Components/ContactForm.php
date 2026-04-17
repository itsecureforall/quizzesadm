<?php

namespace App\Livewire\Components;

use App\Models\Customer;
use Livewire\Component;
use Throwable;

class ContactForm extends Component
{

    public $lastname = null;
    public $firstname = null;
    public $phone_number = null;
    public $email = null;
    public $company = null;
    public $country = null;
    public $subject = null;
    public $msg = null;
    public $checked = null;

    public function contactMessage()
    {
        $this->validate([
            'phone_number'                    => 'required|min:3|max:500',
            'lastname'      => 'required|string|min:3|max:1000',
            'firstname'            => 'required|string|min:3|max:1000',
            'msg'            => 'required|string|min:3|max:10000',
            'subject'            => 'required|string|min:3|max:1000',
            'company'            => 'nullable|string|min:2|max:1000',
            'country'            => 'required|string|min:2|max:2',
            'checked'            => 'required',
            'email'                   => 'required|email|min:3|max:1000',
        ],
            [
                //'new_image.required' => '',
                //'name_vendor.unique' => '',
            ],
            [
                'phone_number'=> 'numéro de téléphone',
                'msg'=> 'message',
                'country'=> 'pays',
                'subject'=> 'sujet',
                'company'=> 'entreprise',
                'email'=> 'adresse email',
            ]
        );

        try{

            $customer = Customer::updateOrCreate(
                [
                    'email' => $this->email
                ],
                [
                    'email' => $this->email,
                    'phone_number' => $this->phone_number,
                    'lastname' => $this->lastname,
                    'firstname' => $this->firstname,
                    'country' => $this->country,
                    'company' => $this->company,
                    'isSubscribed' => true,
                ]
            );

            $customer = $customer->messages()->create([
                'type_message' => "Simple contact",
                'msg_subject' => $this->subject,
                'msg' => $this->msg,
            ]);

            $this->reset();

            noty()->closeWith(['click', 'button'])->addSuccess('Merci pour votre message. Nous vous recontacterons dans les plus brefs délais.');

        }catch(Throwable $e){
            report($e);
            noty()->closeWith(['click', 'button'])->addError('Une erreur s’est produite lors de votre envoi. Veuillez réessayer plus tard.'.$e->getMessage());
        }

    }

    public function render()
    {
        return view('livewire.components.contact-form');
    }
}
