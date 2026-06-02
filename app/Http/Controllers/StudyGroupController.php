<?php

namespace App\Http\Controllers;

use App\Models\StudyGroup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudyGroupController extends Controller
{
    public function index(Request $request): View
    {
        $groups = StudyGroup::query()
            ->with(['creator', 'members'])
            ->withCount(['members', 'sessions', 'notes'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');

                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('subject', 'like', "%{$search}%")
                        ->orWhere('level', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('groups.index', compact('groups'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules(), $this->messages());

        $group = $request->user()->createdStudyGroups()->create($data);
        $group->members()->attach($request->user()->id);

        return redirect()->route('groups.show', $group)->with('status', 'تم إنشاء المجموعة بنجاح.');
    }

    public function show(StudyGroup $group): View
    {
        $group->load([
            'creator',
            'members',
            'sessions' => fn ($query) => $query->with('creator')->orderBy('session_date')->orderBy('session_time'),
            'notes' => fn ($query) => $query->with('user')->latest(),
            'files' => fn ($query) => $query->with('user')->latest(),
        ]);

        return view('groups.show', compact('group'));
    }

    public function update(Request $request, StudyGroup $group): RedirectResponse
    {
        abort_unless($request->user()->isAdmin() || $group->creator_id === $request->user()->id, 403);

        $data = $request->validate($this->rules($group), $this->messages());

        $group->update($data);

        return back()->with('status', 'تم تحديث بيانات المجموعة.');
    }

    public function join(Request $request, StudyGroup $group): RedirectResponse
    {
        if ($group->members()->count() >= $group->max_members) {
            return back()->withErrors(['group' => 'المجموعة ممتلئة حالياً.']);
        }

        $group->members()->syncWithoutDetaching($request->user()->id);

        return back()->with('status', 'تم الانضمام إلى المجموعة.');
    }

    public function destroy(Request $request, StudyGroup $group): RedirectResponse
    {
        abort_unless($request->user()->isAdmin() || $group->creator_id === $request->user()->id, 403);

        $group->delete();

        return redirect()->route('groups.index')->with('status', 'تم حذف المجموعة.');
    }

    private function rules(?StudyGroup $group = null): array
    {
        $uniqueName = Rule::unique('study_groups', 'name')->withoutTrashed();

        if ($group) {
            $uniqueName->ignore($group->id);
        }

        return [
            'name' => ['required', 'string', 'max:120', $uniqueName],
            'subject' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'level' => ['nullable', 'string', 'max:80'],
            'meeting_place' => ['nullable', 'string', 'max:160'],
            'max_members' => ['required', 'integer', 'min:2', 'max:80'],
        ];
    }

    private function messages(): array
    {
        return [
            'name.unique' => 'اسم المجموعة مستخدم بالفعل، يرجى اختيار اسم آخر.',
        ];
    }
}
