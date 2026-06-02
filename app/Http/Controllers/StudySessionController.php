<?php

namespace App\Http\Controllers;

use App\Models\StudyGroup;
use App\Models\StudySession;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class StudySessionController extends Controller
{
    public function store(Request $request, StudyGroup $group): RedirectResponse
    {
        abort_unless($group->hasMember($request->user()) || $request->user()->isAdmin(), 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:140'],
            'agenda' => ['nullable', 'string', 'max:1000'],
            'session_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'session_time' => ['required', 'date_format:H:i'],
        ]);

        $this->ensureSessionIsAtLeastThirtyMinutesApart($request, $group);

        $group->sessions()->create($data + ['creator_id' => $request->user()->id]);

        return back()->with('status', 'تمت إضافة جلسة المراجعة.');
    }

    public function update(Request $request, StudySession $session): RedirectResponse
    {
        abort_unless($request->user()->isAdmin() || $session->group->creator_id === $request->user()->id, 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:140'],
            'agenda' => ['nullable', 'string', 'max:1000'],
            'session_date' => ['required', 'date_format:Y-m-d'],
            'session_time' => ['required', 'date_format:H:i'],
        ]);

        $this->ensureSessionIsAtLeastThirtyMinutesApart($request, $session->group, $session);

        $session->update($data);

        return back()->with('status', 'تم تحديث جلسة المراجعة.');
    }

    public function destroy(Request $request, StudySession $session): RedirectResponse
    {
        abort_unless($request->user()->isAdmin() || $session->creator_id === $request->user()->id, 403);

        $session->delete();

        return back()->with('status', 'تم حذف الجلسة.');
    }

    private function ensureSessionIsAtLeastThirtyMinutesApart(
        Request $request,
        StudyGroup $group,
        ?StudySession $ignoredSession = null
    ): void {
        $sessionDate = (string) $request->input('session_date');
        $sessionTime = (string) $request->input('session_time');
        $requestedAt = CarbonImmutable::createFromFormat('Y-m-d H:i', "{$sessionDate} {$sessionTime}");

        $nearSessionExists = $group->sessions()
            ->whereDate('session_date', $sessionDate)
            ->when($ignoredSession, fn ($query) => $query->whereKeyNot($ignoredSession->id))
            ->get(['id', 'session_date', 'session_time'])
            ->contains(function (StudySession $session) use ($requestedAt, $sessionDate) {
                $sessionAt = CarbonImmutable::createFromFormat(
                    'Y-m-d H:i',
                    "{$sessionDate} ".substr((string) $session->session_time, 0, 5)
                );

                return abs($requestedAt->diffInMinutes($sessionAt, false)) < 30;
            });

        if ($nearSessionExists) {
            throw ValidationException::withMessages([
                'session_time' => 'يجب أن يكون بين جلسات المراجعة في نفس المجموعة نصف ساعة على الأقل.',
            ]);
        }
    }
}
