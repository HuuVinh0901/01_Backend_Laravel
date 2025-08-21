<?php

namespace App\Models;

use Spatie\Activitylog\Models\Activity as SpatieActivity;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Activity extends SpatieActivity
{
    public function causer(): MorphTo
    {
        return $this->morphTo()->withTrashed();
    }
}
