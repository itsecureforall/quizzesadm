<?php

namespace App\Models;

use App\Http\Traits\BelongsToThrough;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Quizze extends Model
{
    use HasFactory;
    use BelongsToThrough;

    protected $keyType = 'string';
    protected $casts = [
        'id' => 'string'
    ];

    public $incrementing = false;

    protected $fillable = [
        'title',
        'slug',
        'level',
        'type',
        'description',
        'visibility',
        'max_grade',
        'passing_grade',
        'unit',
        'max_number_questions',
        'length_of_quiz',
        'random_number_generic_config',
        'config',
        'last_config',
        'course_id',
        'course_section_id',
        'course_lesson_id',
        'status',
    ];

    public function questions()
    {
        return $this->hasMany(Question::class, 'quizze_id')->orderBy('created_at');
    }

    public function configs()
    {
        return $this->hasMany(QuizConfig::class);
    }

    public function configs_fixed()
    {
        return $this->hasMany(QuizConfig::class)->where('config','FIXED');
    }

    public function configs_random()
    {
        return $this->hasMany(QuizConfig::class)->where('config','AUTO');
    }

    public function questions_random()
    {
        return $this->hasMany(QuizRandomQuestion::class, 'quizze_id');
    }

    public function configs_manual()
    {
        return $this->hasMany(QuizConfig::class)->where('config','MANUAL');
    }

    public function questionsGeneric()
    {
        return $this->hasMany(Question::class)->where('course_section_id', '=', null);
    }

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function vendor()
    {
        return $this->belongsToThrough(Vendor::class, Course::class, 'course_id');
    }

    /**
     * @return void
     */
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($obj) {
            $obj->id = Str::uuid()->toString();
            $obj->slug = Str::slug($obj->title);
        });

        static::updating(function ($obj) {
            $obj->slug = Str::slug($obj->title);
        });

        static::deleting(function($obj) { // before delete() method call this
            return true;
        });
    }
}
