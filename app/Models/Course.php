<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class Course extends Model
{
    use HasFactory;
    use Notifiable;
    protected $keyType = 'string';
    protected $casts = [
        'id' => 'string'
    ];

    public $incrementing = false;

    protected $fillable = [
        'reference',
        'slug',
        'acronym',
        'version',
        'type',
        'title',
        'subtitle',
        'description',
        'short_description',

        'course_content',
        'operational_objectives',
        'learning_objectives',
        'target_audience',
        'requirement',

        'duration_days',
        'duration_hours',

        'difficulty_level',
        'learner_accessibility',

        'price_with_exam',
        'show_price',

        'price_classroom',
        'old_price_classroom',

        'price_e_learning',
        'old_price_e_learning',

        'accessibility_remote_classroom',
        'accessibility_classroom',
        'accessibility_on_company_premises',
        'accessibility_e_learning',

        'intro_video_check',
        'video',
        'youtube_video_id',


        'exam_price',
        'exam_name',
        'exam_description',
        'exam_code',
        'exam_number_question',
        'exam_duration',
        'exam_availability',// en heure
        'exam_option',

        'brochure',

        'meta_title',
        'meta_description',
        'meta_keywords',


        'drip_content',

        'date_created',
        'created_by',
        'date_published',
        'published_by',
        'date_unpublished',
        'unpublished_by',

        'status',
        'category_id',
        'vendor_id',
    ];

    /**
     * @return string|null
     */
    public function getCreationDateAttribute(): ?string
    {
        return $this->date_created ? Carbon::parse($this->date_created)->translatedFormat('d M Y') : null;
    }

    /**
     * @return string|null
     */
    public function getPublicationDateAttribute(): ?string
    {
        return $this->date_published ? Carbon::parse($this->date_published)->translatedFormat('d M Y') : null;
    }

    /**
     * Get the platform that owns the domain.
     */
    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class , 'published_by', 'id');
    }

    /**
     * Get the platform that owns the domain.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class , 'created_by', 'id');
    }

    public function getMetaAttribute()
    {
        return (bool)$this->meta_description;
    }

    public function sections()
    {
        return $this->hasMany(CourseSection::class, 'course_id')->orderBy('position');
    }

    public function quizzes()
    {
        return $this->hasMany(Quizze::class, 'quizze_id');
    }

    /**
     * Get all of the deployments for the project.
     */
    public function lessons(): HasManyThrough
    {
        return $this->hasManyThrough(CourseLesson::class, CourseSection::class, 'course_id','course_section_id');
    }

    /**
     * Get all of the tags for the post.
     */
    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }

    public function picture(): MorphOne
    {
        return $this->morphOne(Image::class, 'imageable', 'imageable_type', 'imageable_id');
    }

    public function thumbnail(): MorphOne
    {
        return $this->morphOne(Image::class, 'imageable', 'imageable_type', 'imageable_id')->where('collection_name','thumbnail');
    }

    public function cloudinaryImage(): MorphOne
    {
        return $this->morphOne(Image::class, 'imageable', 'imageable_type', 'imageable_id')->where('disk','cloudinary');
    }

    public function cover(): MorphOne
    {
        return $this->morphOne(Image::class, 'imageable', 'imageable_type', 'imageable_id')->where('collection_name','cover');
    }

    /**
     * Get the platform that owns the domain.
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class , 'vendor_id', 'id');
    }

    /**
     * Get the platform that owns the domain.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class , 'category_id', 'id');
    }

    /**
     * @return void
     */
    protected static function boot()
    {
        parent::boot();
        static::creating(function (Model $model) {
            $authUser = auth()->user();
            $model->id = Str::uuid()->toString();
            $model->slug = Str::slug($model->title);
            $model->created_by = $authUser->id;
            $model->date_created = Carbon::now();
        });

        static::updating(function (Model $model) {
            $model->slug = Str::slug($model->title);
        });

        static::deleting(function($model) { // before delete() method call this

            return true;
        });
    }
}
