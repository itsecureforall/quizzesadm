<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class QuizRandomQuestion extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    protected $casts = [
        'id' => 'string'
    ];

    protected $fillable = [
        'quizze_id',
        'course_section_id',
        'number_questions_to_draw',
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
