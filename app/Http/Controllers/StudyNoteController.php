<?php

namespace App\Http\Controllers;

use App\Models\StudyGroup;
use App\Models\StudyNote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StudyNoteController extends Controller
{
    public function store(Request $request, StudyGroup $group): RedirectResponse
    {
        abort_unless($group->hasMember($request->user()) || $request->user()->isAdmin(), 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:140'],
            'content' => ['required', 'string', 'max:3000'],
        ]);

        $group->notes()->create($data + ['user_id' => $request->user()->id]);

        return back()->with('status', 'تمت إضافة الملاحظة.');
    }

    public function update(Request $request, StudyNote $note): RedirectResponse
    {
        abort_unless($request->user()->isAdmin() || $note->group->creator_id === $request->user()->id, 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:140'],
            'content' => ['required', 'string', 'max:3000'],
        ]);

        $note->update($data);

        return back()->with('status', 'تم تحديث الملاحظة.');
    }

    public function destroy(Request $request, StudyNote $note): RedirectResponse
    {
        abort_unless($request->user()->isAdmin() || $note->user_id === $request->user()->id, 403);

        $note->delete();

        return back()->with('status', 'تم حذف الملاحظة.');
    }
}
