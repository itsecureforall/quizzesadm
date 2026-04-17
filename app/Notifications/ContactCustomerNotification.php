<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactCustomerNotification extends Notification
{
    use Queueable;
    private $customer_name;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($customer_name)
    {
        $this->customer_name = $customer_name;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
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
            ->subject("L'équipe ".env('APP_NAME')." vous remercie")
            ->from(env('MAIL_USERNAME'), env('APP_NAME'))
            //->cc('contact@admsecur.com')
            ->replyTo('contact@rizesolutions.ma', "Contact")
            ->view(
                [
                'emails.html.contactCustomer',
                'emails.text.contactCustomer'
                ],
                [
                'customer_name' =>  $this->customer_name,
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
            //
        ];
    }
}
