<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CourseSection extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    protected $casts = [
        'id' => 'string'
    ];

    public $incrementing = false;

    protected $fillable = [
        'course_id',
        'title',
        'position',
        'short_description',
        'average_weight',
    ];

    public function course() {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function lessons() {
        return $this->hasMany(CourseLesson::class, 'course_section_id')->orderBy('position');
    }

    public function questions() {
        return $this->hasMany(Question::class, 'course_section_id');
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
            return true;
        });

        static::deleting(function($model) { // before delete() method call this

            return true;
        });
    }
}
