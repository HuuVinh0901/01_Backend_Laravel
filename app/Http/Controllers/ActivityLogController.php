<?php

namespace App\Http\Controllers;

use App\Http\Resources\ActivityResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use App\Models\Activity;
use Illuminate\Support\Facades\Log;

class ActivityLogController extends Controller
{
    use ApiResponseTrait;
    public function index(Request $request)
    {
        $logs = Activity::with('causer')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        Log::info($logs);
        return ActivityResource::collection($logs);
    }
}
