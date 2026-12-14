<?php

namespace Neo4j\LaravelBoost\Tests\Unit\ContainerGraph\Fixtures\Models;

use Illuminate\Database\Eloquent\Model;

class ScopedParent extends Model
{
    public function scopeVisible($query)
    {
        return $query->where('visible', true);
    }

    public function getNiceNameAttribute(): string
    {
        return 'nice';
    }
}
