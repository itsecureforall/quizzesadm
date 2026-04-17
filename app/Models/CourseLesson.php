<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CourseLesson extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    protected $casts = [
        'id' => 'string'
    ];

    public $incrementing = false;

    protected $fillable = [
        'course_id',
        'course_section_id',
        'title',
        'position',
        'learner_accessibility',
        'lesson_type',
        'video_file_path',
        'image_file_path',
        'pdf_file_path',
        'audio_file_path',
        'youtube_video_id',

        'after_day',
        'unlock_date',

        'number',
        'content',
        'ressource',
        'duration',
    ];

    public function section() {
        return $this->belongsTo(CourseSection::class, 'course_section_id');
    }

    /**
     * @return void
     */
    protected static function boot()
    {
        parent::boot();
        static::creating(function (Model $model) {
            $model->id = Str::uuid()->toString();
        });

        static::updating(function (Model $model) {

        });

        static::deleting(function($model) { // before delete() method call this

            return true;
        });
    }
}
