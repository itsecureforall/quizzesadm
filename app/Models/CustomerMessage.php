<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;

class CustomerMessage extends Model
{
    use HasFactory;
    use Notifiable;

    protected $casts = [
        //'status_vendor' => 'boolean'
    ];

    protected $fillable = [
        'contact_id',
        'section_customer_message',
        'msg_subject_customer_message',
        'msg_customer_message',
        'notice_receipt_customer_message',
    ];


    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'contact_id');
    }
}
