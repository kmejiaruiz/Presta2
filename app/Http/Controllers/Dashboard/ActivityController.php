<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Spatie\Activitylog\Models\Activity;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $logs = Activity::query()
            ->latest()
            ->with(['causer:id,name,username'])
            ->select('id', 'log_name', 'event', 'description', 'subject_type', 'subject_id', 'causer_id', 'causer_type', 'created_at')
            ->paginate();

        return Inertia::render('dashboard/activity/activity-index', [
            'logs' => $logs,
        ]);
    }

    public function show(Activity $activity)
    {
        $activity->load(['causer', 'subject']);

        return Inertia::render('dashboard/activity/activity-show', [
            'activity' => $activity,
        ]);
    }
}
