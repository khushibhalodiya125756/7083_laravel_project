<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'action', 'subject_type']);

        $logs = ActivityLog::query()
            ->when(filled($filters['search'] ?? null), function ($query) use ($filters): void {
                $like = '%'.trim((string) $filters['search']).'%';
                $query->where(function ($sub) use ($like): void {
                    $sub->where('actor_name', 'like', $like)
                        ->orWhere('subject_label', 'like', $like)
                        ->orWhere('description', 'like', $like);
                });
            })
            ->when(filled($filters['action'] ?? null), fn ($q) => $q->where('action', $filters['action']))
            ->when(filled($filters['subject_type'] ?? null), fn ($q) => $q->where('subject_type', $filters['subject_type']))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $actions = ActivityLog::query()->distinct()->orderBy('action')->pluck('action');
        $subjectTypes = ActivityLog::query()->distinct()->orderBy('subject_type')->pluck('subject_type');

        return view('activities.index', compact('logs', 'filters', 'actions', 'subjectTypes'));
    }
}
