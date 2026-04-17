<?php

namespace App\Observers;

use App\Models\CustomerCarrer;

class CarrerRequestObserver
{
    /**
     * Handle the CustomerCarrer "created" event.
     */
    public function created(CustomerCarrer $customerCarrer): void
    {
        //
    }

    /**
     * Handle the CustomerCarrer "updated" event.
     */
    public function updated(CustomerCarrer $customerCarrer): void
    {
        //
    }

    /**
     * Handle the CustomerCarrer "deleted" event.
     */
    public function deleted(CustomerCarrer $customerCarrer): void
    {
        //
    }

    /**
     * Handle the CustomerCarrer "restored" event.
     */
    public function restored(CustomerCarrer $customerCarrer): void
    {
        //
    }

    /**
     * Handle the CustomerCarrer "force deleted" event.
     */
    public function forceDeleted(CustomerCarrer $customerCarrer): void
    {
        //
    }
}
