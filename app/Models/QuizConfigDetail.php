<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class QuizConfigDetail extends Model
{
    use HasFactory;

    /*protected $keyType = 'string';
    protected $casts = [
        'id' => 'string'
    ];*/

    public $incrementing = false;

    // Désactiver les timestamps
    public $timestamps = false;

    protected $fillable = [
        'quiz_config_id',
        'question_id',
        'quizze_id',
    ];

    /**
     * @return void
     */
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($obj) {
            //$obj->id = Str::uuid()->toString();
        });

        static::updating(function (Model $model) {
        });

        static::deleting(function($model) { // before delete() method call this
            return true;
        });
    }
}
