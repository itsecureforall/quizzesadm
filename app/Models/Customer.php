<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

class Customer extends Model
{
    use HasFactory;
    use Notifiable;

    protected $casts = [
        //'status_vendor' => 'boolean'
    ];

    protected $fillable = [
        'lastname_customer',
        'firstname_customer',
        'email_customer',
        'company_customer',
        'country_customer',
        'job_customer',
        'phone_number_customer',
        'is_eligible_marketing_customer'
    ];

    /**
     * Get the dns for the platform.
     */
    public function mails(): HasMany
    {
        return $this->hasMany(CustomerMessage::class, '', '');
    }
}
