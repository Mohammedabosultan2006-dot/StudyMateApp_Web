<?php

namespace App\Http\Controllers;

use App\Models\StudyFile;
use App\Models\StudyGroup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StudyFileController extends Controller
{
    public function store(Request $request, StudyGroup $group): RedirectResponse
    {
        abort_unless($group->hasMember($request->user()) || $request->user()->isAdmin(), 403);

        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:160'],
            'file' => [
                'required',
                'file',
                'max:10240',
                'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,zip,rar,png,jpg,jpeg',
            ],
        ]);

        $uploadedFile = $data['file'];
        $extension = $uploadedFile->getClientOriginalExtension();
        $storedName = Str::uuid().($extension ? ".{$extension}" : '');
        $path = $uploadedFile->storeAs("study-files/{$group->id}", $storedName, 'local');

        $group->files()->create([
            'user_id' => $request->user()->id,
            'title' => $data['title'] ?? null,
            'original_name' => $uploadedFile->getClientOriginalName(),
            'path' => $path,
            'mime_type' => $uploadedFile->getClientMimeType(),
            'size' => $uploadedFile->getSize(),
        ]);

        return back()->with('status', 'تم رفع الملف ومشاركته مع المجموعة.');
    }

    public function download(Request $request, StudyFile $file): StreamedResponse
    {
        $file->load('group.members');

        abort_unless($file->group->hasMember($request->user()) || $request->user()->isAdmin(), 403);
        abort_unless(Storage::disk('local')->exists($file->path), 404);

        return Storage::disk('local')->download($file->path, $file->original_name);
    }

    public function destroy(Request $request, StudyFile $file): RedirectResponse
    {
        $file->load('group');

        abort_unless(
            $request->user()->isAdmin()
                || $file->user_id === $request->user()->id
                || $file->group->creator_id === $request->user()->id,
            403
        );

        $file->forceDelete();

        return back()->with('status', 'تم حذف الملف.');
    }
}
