<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;
    use Notifiable;

    protected $casts = [
        'is_active_category' => 'boolean'
    ];

    protected $fillable = [
        'name_category',
        'parent',
        'slug_category',
        'is_active_category',
    ];

    public function image_category(): MorphOne
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    public function cover_category(): MorphOne
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function (Model $model) {
            $model->slug_category = Str::slug($model->name_category);
        });

        static::updating(function (Model $model) {
            $model->slug_category = Str::slug($model->name_category);
        });

        static::deleting(function($model) { // before delete() method call this

            return true;
        });
    }
}
