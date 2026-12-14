<?php

namespace Neo4j\LaravelBoost\Tests\Unit\ContainerGraph\Fixtures\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SelfBoundParent extends Model
{
    public function children(): HasMany
    {
        return $this->hasMany(self::class);
    }

    public function copies(): HasMany
    {
        return $this->hasMany(static::class);
    }
}
