<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class QuestionOption extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    protected $casts = [
        'id' => 'string'
    ];

    public $incrementing = false;

    protected $fillable = [
        'question_id',
        'option',
        'correct',
    ];

    /**
     * @return void
     */
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($obj) {
            $obj->id = Str::uuid()->toString();
        });

        static::updating(function (Model $model) {
        });

        static::deleting(function($model) { // before delete() method call this
            return true;
        });
    }
}
