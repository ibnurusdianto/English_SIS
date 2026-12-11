<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('manage-settings');

        $search = $request->string('search')->toString();
        $causerId = $request->filled('causer_id') ? $request->integer('causer_id') : null;
        $date = $request->string('date')->toString();

        $logs = Activity::query()
            ->with(['causer'])
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('description', 'like', "%{$search}%")
                        ->orWhere('log_name', 'like', "%{$search}%")
                        ->orWhere('event', 'like', "%{$search}%");
                });
            })
            ->when($causerId !== null, fn ($q) => $q->where('causer_type', User::class)->where('causer_id', $causerId))
            ->when($date !== '', fn ($q) => $q->whereDate('created_at', $date))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.activity-logs.index', [
            'logs' => $logs,
            'users' => User::query()->orderBy('name')->get(['id', 'name']),
            'filters' => [
                'search' => $search,
                'causer_id' => $causerId,
                'date' => $date,
            ],
        ]);
    }
}
