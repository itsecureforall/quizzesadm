<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Tag extends Model
{
    use HasFactory;

    /**
     * Get all of the posts that are assigned this tag.
     */
    public function courses(): MorphToMany
    {
        return $this->morphedByMany(Course::class, 'taggable');
    }

    /**
     * Get all of the training that are assigned this tag.
     */
    public function videos(): MorphToMany
    {
        return $this->morphedByMany(Training::class, 'taggable');
    }

    /**
     * Get all of the training that are assigned this tag.
     */
    public function events(): MorphToMany
    {
        return $this->morphedByMany(Training::class, 'taggable');
    }
}
