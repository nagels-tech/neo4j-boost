<?php

namespace Neo4j\LaravelBoost\Tests\Unit\ContainerGraph\Fixtures\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Model;

class AttributedScope extends Model
{
    #[Scope]
    protected function active($query)
    {
        return $query->where('active', true);
    }
}
