<?php

namespace App\Http\Controllers;

use App\Models\StudyGroup;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->isAdmin(), 403);

        return view('admin.index', [
            'users' => User::withCount(['studyGroups', 'createdStudyGroups'])->latest()->paginate(8),
            'groups' => StudyGroup::with('creator')->withCount(['members', 'sessions', 'notes', 'files'])->latest()->take(8)->get(),
            'deletedGroupsCount' => StudyGroup::onlyTrashed()->count(),
        ]);
    }

    public function deletedGroups(Request $request): View
    {
        abort_unless($request->user()->isAdmin(), 403);

        $groups = StudyGroup::onlyTrashed()
            ->with('creator')
            ->withCount([
                'members',
                'sessions' => fn ($query) => $query->withTrashed(),
                'notes' => fn ($query) => $query->withTrashed(),
                'files' => fn ($query) => $query->withTrashed(),
            ])
            ->latest('deleted_at')
            ->paginate(10);

        return view('admin.deleted-groups', compact('groups'));
    }

    public function restoreGroup(Request $request, int $group): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $group = StudyGroup::onlyTrashed()->findOrFail($group);
        $group->restore();

        return back()->with('status', 'تم استرجاع المجموعة مع جلساتها وملاحظاتها.');
    }

    public function forceDeleteGroup(Request $request, int $group): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $group = StudyGroup::onlyTrashed()->findOrFail($group);
        $group->forceDelete();

        return back()->with('status', 'تم حذف المجموعة نهائياً.');
    }

    public function destroyUser(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);
        abort_if($request->user()->is($user), 403);

        $user->delete();

        return back()->with('status', 'تم حذف المستخدم.');
    }
}
