<?php

namespace App\Http\Controllers;

use App\Models\StudyGroup;
use App\Models\StudyFile;
use App\Models\StudyNote;
use App\Models\StudySession;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $myGroups = $user->studyGroups()
            ->withCount(['members', 'sessions', 'notes', 'files'])
            ->latest()
            ->take(4)
            ->get();

        $upcomingSessions = StudySession::query()
            ->with(['group', 'creator'])
            ->whereDate('session_date', '>=', now()->toDateString())
            ->whereHas('group.members', fn ($query) => $query->whereKey($user->id))
            ->orderBy('session_date')
            ->orderBy('session_time')
            ->take(5)
            ->get();

        return view('dashboard', [
            'myGroups' => $myGroups,
            'upcomingSessions' => $upcomingSessions,
            'stats' => [
                'groups' => $user->studyGroups()->count(),
                'sessions' => $upcomingSessions->count(),
                'notes' => StudyNote::whereHas('group.members', fn ($query) => $query->whereKey($user->id))->count(),
                'files' => StudyFile::whereHas('group.members', fn ($query) => $query->whereKey($user->id))->count(),
                'available' => StudyGroup::count(),
            ],
            'adminStats' => $user->isAdmin() ? [
                'users' => User::count(),
                'groups' => StudyGroup::count(),
                'sessions' => StudySession::count(),
                'notes' => StudyNote::count(),
                'files' => StudyFile::count(),
            ] : null,
        ]);
    }
}
