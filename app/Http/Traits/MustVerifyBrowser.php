<?php

namespace App\Http\Traits;

use App\Notifications\SendEmailBrowserVerificationNotification;
use Illuminate\Auth\Notifications\VerifyEmail;

trait MustVerifyBrowser
{
    /**
     * Determine if the user has verified their email address.
     *
     * @return bool
     */
    public function hasVerifiedEmail()
    {
        return $this->session()->exists();
    }

    /**
     * Mark the given user's email as verified.
     *
     * @return bool
     */
    public function markEmailAsVerified()
    {
        /*return $this->forceFill([
            'email_verified_at' => $this->freshTimestamp(),
        ])->save();*/
    }

    /**
     * Send the email verification notification.
     *
     * @return void
     */
    public function sendBrowserVerificationNotification()
    {
        $this->notify(new SendEmailBrowserVerificationNotification());
    }

    /**
     * Get the email address that should be used for verification.
     *
     * @return string
     */
    public function getEmailForVerification()
    {
        return $this->email;
    }
}
