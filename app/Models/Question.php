<?php

namespace App\Models;

use App\Http\Traits\BelongsToThrough;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Str;

class Question extends Model
{
    use HasFactory;
    use BelongsToThrough;

    protected $keyType = 'string';
    protected $casts = [
        'id' => 'string'
    ];

    public $incrementing = false;

    protected $fillable = [
        'quizze_id',
        'question',
        'point',
        'level',
        'type_answer',
        'justifications',
        'course_section_id',
        'course_lesson_id',
    ];

    public function quiz() {
        return $this->belongsTo(Quizze::class, 'quizze_id');
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(CourseSection::class, 'course_section_id');
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(CourseLesson::class, 'course_lesson_id');
    }

    public function options(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(QuestionOption::class, 'question_id')->orderBy('created_at');
    }

    public function getFirstCorrectOption()
    {
        return $this->options()
            ->where('correct', 1)
            ->pluck('id');
            //->first();
    }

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
