<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class Vendor extends Model
{
    use HasFactory;
    use Notifiable;
    use \App\Http\Traits\BelongsToThrough;

    protected $casts = [
        'is_active_vendor' => 'boolean'
    ];

    protected $fillable = [
        'name_vendor',
        'slug_vendor',
        'description_vendor',
        'short_description_vendor',
        'url_vendor',
        'type_partnership_vendor',
        'level_partnership_vendor',
        'image_vendor',
        'brochure_vendor',
        'is_active_vendor'
    ];

    public function thumbnail(): MorphOne
    {
        return $this->morphOne(Image::class, 'imageable', 'imageable_type', 'imageable_id')->where('collection_name','thumbnail');
    }

    public function image(): MorphOne
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    public function cover(): MorphOne
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    public function courses()
    {
        return$this->hasMany(Course::class, 'vendor_id');
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function (Model $model) {
            $model->slug_vendor = Str::slug($model->name_vendor);
        });

        static::deleting(function($model) { // before delete() method call this

            return true;
        });
    }

    /**
     * Get the dns for the platform.
     */
    public function trainings(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Training::class);
    }
}
