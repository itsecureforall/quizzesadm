<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactAdministratorNotification extends Notification
{
    use Queueable;
    private $admin;
    //public $message;

    private $lastname , $job;
    private $firstname;
    private $phone_number;
    private $email;
    private $company;
    private $country;
    private $subject;
    private $msg;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($customer,$message,$admin)
    {
        $this->lastname = $customer->lastname;
        $this->firstname = $customer->firstname;
        $this->phone_number = $customer->phone_number;
        $this->email = $customer->email;
        $this->company = $customer->company;
        $this->job = $customer->job;
        $this->country = $customer->country;

        $this->subject = $message->msg_subject;
        $this->msg = $message->msg;
        $this->admin = $admin;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return [
            'mail',
            //'database'
        ];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject("Une demande de contact ".env('APP_NAME'))
            ->cc('a.christianamoussou@gmail.com')
            //->cc('contact@admsecur.com')
            ->view(
                [
                    'emails.html.contactAdministrator',
                    'emails.text.contactAdministrator'
                ],
                [
                    'admin_name' =>  $this->admin,
                    'email' =>  $this->email,
                    'lastname' =>  $this->lastname,
                    'firstname' =>  $this->firstname,
                    'country' =>  $this->country,
                    'company' =>  $this->company,
                    'job' =>  $this->job,
                    'section' =>  "Contact visiteur",
                    'phone_number' =>  $this->phone_number,
                    'msg_subject' => $this->subject,
                    'msg' => $this->msg,
                ]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'admin_name' =>  $this->admin,
            'email' =>  $this->email,
            'lastname' =>  $this->lastname,
            'firstname' =>  $this->firstname,
            'country' =>  $this->country,
            'company' =>  $this->company,
            'job' =>  $this->job,
            'phone_number' =>  $this->phone_number,
            'msg_subject' => $this->subject,
            'msg' => $this->msg,
        ];
    }
}
