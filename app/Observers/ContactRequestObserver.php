<?php

namespace App\Observers;

use App\Events\NewContactRequestRegistered;
use App\Models\CustomerMessage;

class ContactRequestObserver
{
    /**
     * Handle the CustomerMessage "created" event.
     */
    public function created(CustomerMessage $customerMessage): void
    {
        //dd($customerMessage);
        event(new NewContactRequestRegistered($customerMessage));
    }

    /**
     * Handle the CustomerMessage "updated" event.
     */
    public function updated(CustomerMessage $customerMessage): void
    {
        //
    }

    /**
     * Handle the CustomerMessage "deleted" event.
     */
    public function deleted(CustomerMessage $customerMessage): void
    {
        //
    }

    /**
     * Handle the CustomerMessage "restored" event.
     */
    public function restored(CustomerMessage $customerMessage): void
    {
        //
    }

    /**
     * Handle the CustomerMessage "force deleted" event.
     */
    public function forceDeleted(CustomerMessage $customerMessage): void
    {
        //
    }
}
