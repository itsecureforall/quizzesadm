<?php

namespace App\Http\Eloquent\Relations;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Concerns\SupportsDefaultModels;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;


class MorphOneThrough extends \Illuminate\Database\Eloquent\Relations\HasOneThrough
{
    protected string $morphId;
    protected string $morphType;


    public function __construct(Builder $query, Model $farParent, Model $throughParent, $firstTypeKey, $firstKey, $secondKey, $localKey, $secondLocalKey)
    {
        $this->morphId = $firstKey;
        $this->morphType = $firstTypeKey;
        parent::__construct($query, $farParent, $throughParent, $this->morphId, $secondKey, $localKey, $secondLocalKey);
    }

    public function addConstraints()
    {
        $localValue = $this->farParent[$this->localKey];

        $this->performJoin();

        if (static::$constraints) {
            $this->query->where([
                [$this->getQualifiedFirstKeyName(), '=', $localValue],
                [$this->throughParent->qualifyColumn($this->morphType), '=', get_class($this->farParent)]
            ]);
        }
    }
}
