<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class QuizAttempt extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    protected $casts = [
        'id' => 'string'
    ];

    public $incrementing = false;

    protected $fillable = [
        'visitor',
        'score',
        'customer_id',
        'user_id',
        'questions',
    ];

    public function answers(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(QuizAttemptAnswer::class, 'quiz_attempt_id');
    }

    /**
     * @return void
     */
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($obj) {
            $authUser = auth()->user();
            $obj->id = Str::uuid()->toString();
            $obj->user_id = $authUser?->id;
        });

        static::updating(function (Model $model) {
        });

        static::deleting(function($model) { // before delete() method call this
            return true;
        });
    }
}
