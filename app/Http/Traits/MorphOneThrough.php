<?php
namespace App\Http\Traits;

use App\Http\Eloquent\Relations\MorphOneThrough as MorphOneThroughAlias;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use App\Http\Eloquent\Relations\BelongsToThrough as Relation;

trait MorphOneThrough
{

    public function morphOneThrough($related, $through, $name, $firstKey = null, $type = null, $secondKey = null, $localKey = null, $secondLocalKey = null): MorphOneThroughAlias
    {

        $through = new $through;

        [$type, $id] = $this->getMorphs($name, $type, $firstKey);
        $firstKey = $firstKey ?: $id;

        $secondKey = $secondKey ?: $through->getForeignKey();

        dd($related,$through,$type);
        return $this->newMorphOneThrough(
            $this->newRelatedInstance($related)->newQuery(), $this, $through, $type,
            $firstKey, $secondKey, $localKey ?: $this->getKeyName(),
            $secondLocalKey ?: $through->getKeyName()
        );
    }

    protected function newMorphOneThrough(Builder $query, Model $farParent, Model $throughParent, $firstTypeKey, $firstKey, $secondKey, $localKey, $secondLocalKey): MorphOneThroughAlias
    {
        return new MorphOneThroughAlias($query, $farParent, $throughParent, $firstTypeKey, $firstKey, $secondKey, $localKey, $secondLocalKey);
    }
}
