<?php

namespace App\Providers;

use App\Events\NewContactRequestRegistered;
use App\Listeners\NewContactRequestNotifyAdminsListener;
use App\Listeners\NewContactRequestNotifyCustomerListener;
use App\Models\CustomerMessage;
use App\Observers\ContactRequestObserver;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            //SendEmailVerificationNotification::class,
        ],
        NewContactRequestRegistered::class => [
            NewContactRequestNotifyCustomerListener::class,
            NewContactRequestNotifyAdminsListener::class
        ]
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        CustomerMessage::observe(ContactRequestObserver::class);
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
