<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class Training extends Model
{
    use HasFactory;
    use Notifiable;

    //protected $primaryKey = 'slug_training';

    protected $casts = [
        /*'certifying_training' => 'boolean',
        'remote_training' => 'boolean',
        'show_price_training' => 'boolean',
        'classroom_training' => 'boolean',
        'is_intra_company_training' => 'boolean',
        'duration_days_training' => 'integer',
        'duration_hours_training' => 'integer',
        'is_active_training' => 'boolean',*/
    ];

    public function getRouteKeyName(){
        //slug is a string and this string is the column in your database you created.
        return "slug_training";
    }
    //protected $primaryKey = 'slug_training';

    protected $fillable = [
        'reference_training',
        'name_training',
        'slug_training',
        'acronym_training',
        'type_training',
        'price_training',
        'price_with_exam_training',
        'show_price_training',
        'level_training',
        'certifying_training',
        'remote_training',
        'classroom_training',
        'short_description_training',
        'description_training',
        'course_agenda_training',
        'operational_objectives_training',
        'learning_objectives_training',
        'target_audience_training',
        'requirement_training',
        'is_intra_company_training',

        'duration_days_training',
        'duration_hours_training',

        'exam_name_training',
        'exam_description_training',
        'exam_code_training',
        'exam_number_question_training',
        'exam_duration_training',
        'exam_availability_training',
        'exam_option_training',
        'brochure_training',

        'meta_keywords_training',
        'meta_description_training',

        'is_active_training',
        'category_id',
        'vendor_id',
    ];

    public function getMetaAttribute()
    {
        return (bool)$this->meta_description_training;
    }

    /**
     * Get all of the tags for the post.
     */
    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }

    public function image(): MorphOne
    {
        return $this->morphOne(Image::class, 'imageable', 'imageable_type', 'imageable_id')->where('collection_name','image');
    }

    public function cover(): MorphOne
    {
        return $this->morphOne(Image::class, 'imageable', 'imageable_type', 'imageable_id')->where('collection_name','cover');
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function (Model $model) {
            $model->slug_training = Str::slug($model->name_training);
        });

        static::updating(function (Model $model) {
            $model->slug_training = Str::slug($model->name_training);
        });

        static::deleting(function($model) { // before delete() method call this

            return true;
        });
    }

    /**
     * Get the platform that owns the domain.
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class , 'vendor_id', 'id');
    }

    public function bookings()
    {
        return $this->hasMany(BookingEvent::class);
    }

    public function sessions()
    {
        /*$date = Carbon::now();
        $startDate = Carbon::createFromFormat('Y-m-d', da);
        $endDate = Carbon::createFromFormat('Y-m-d', '2022-06-30');*/
        //dd(date("Y-m-d"));
        return $this->hasMany(Event::class)
            ->where('start_date_event', '>=', date("Y-m-d"))
            ->whereNotNull('start_date_event')
            ->where('online', true);
    }

    /**
     * Get the platform that owns the domain.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class , 'category_id', 'id');
    }

}
