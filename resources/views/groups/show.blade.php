<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-bold text-cyan-700">{{ $group->subject }} / {{ $group->level ?: 'عام' }}</p>
                <h1 class="mt-1 text-2xl font-extrabold">{{ $group->name }}</h1>
            </div>
            @php($joined = $group->hasMember(auth()->user()))
            @unless ($joined)
                <form method="POST" action="{{ route('groups.join', $group) }}">
                    @csrf
                    <button class="rounded-md bg-cyan-600 px-4 py-2 text-sm font-bold text-white hover:bg-cyan-500">انضم إلى المجموعة</button>
                </form>
            @endunless
        </div>
    </x-slot>

    <div class="bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-md border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-6 rounded-md border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">{{ $errors->first() }}</div>
            @endif

            @php($canManageGroup = auth()->user()->isAdmin() || $group->creator_id === auth()->id())

            <div class="grid gap-6 lg:grid-cols-3">
                <section class="lg:col-span-2 space-y-6">
                    <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="grid gap-4 md:grid-cols-3">
                            <div>
                                <p class="text-sm text-slate-500">منشئ المجموعة</p>
                                <p class="mt-1 font-extrabold text-slate-950">{{ $group->creator->name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-slate-500">مكان اللقاء</p>
                                <p class="mt-1 font-extrabold text-slate-950">{{ $group->meeting_place ?: 'غير محدد' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-slate-500">الأعضاء</p>
                                <p class="mt-1 font-extrabold text-slate-950">{{ $group->members->count() }} / {{ $group->max_members }}</p>
                            </div>
                        </div>
                        <p class="mt-5 leading-7 text-slate-600">{{ $group->description ?: 'لا يوجد وصف بعد.' }}</p>
                        @if($canManageGroup)
                            <form method="POST" action="{{ route('groups.update', $group) }}" class="mt-6 border-t border-slate-100 pt-5">
                                @csrf
                                @method('PATCH')
                                <h2 class="text-lg font-extrabold text-slate-950">تعديل بيانات المجموعة</h2>
                                <div class="mt-4 grid gap-3 md:grid-cols-2">
                                    <div>
                                        <label class="text-sm font-bold text-slate-700">اسم المجموعة</label>
                                        <input name="name" value="{{ old('name', $group->name) }}" class="mt-1 w-full rounded-md border-slate-200 text-sm" required>
                                    </div>
                                    <div>
                                        <label class="text-sm font-bold text-slate-700">المادة</label>
                                        <input name="subject" value="{{ old('subject', $group->subject) }}" class="mt-1 w-full rounded-md border-slate-200 text-sm" required>
                                    </div>
                                    <div>
                                        <label class="text-sm font-bold text-slate-700">المستوى</label>
                                        <input name="level" value="{{ old('level', $group->level) }}" class="mt-1 w-full rounded-md border-slate-200 text-sm">
                                    </div>
                                    <div>
                                        <label class="text-sm font-bold text-slate-700">عدد الأعضاء</label>
                                        <input name="max_members" type="number" min="2" max="80" value="{{ old('max_members', $group->max_members) }}" class="mt-1 w-full rounded-md border-slate-200 text-sm" required>
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="text-sm font-bold text-slate-700">مكان اللقاء</label>
                                        <input name="meeting_place" value="{{ old('meeting_place', $group->meeting_place) }}" class="mt-1 w-full rounded-md border-slate-200 text-sm">
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="text-sm font-bold text-slate-700">وصف مختصر</label>
                                        <textarea name="description" rows="3" class="mt-1 w-full rounded-md border-slate-200 text-sm">{{ old('description', $group->description) }}</textarea>
                                    </div>
                                </div>
                                <button class="mt-4 rounded-md bg-cyan-600 px-4 py-2 text-sm font-bold text-white hover:bg-cyan-500">حفظ التعديل</button>
                            </form>

                            <form method="POST" action="{{ route('groups.destroy', $group) }}" class="js-delete-form mt-3" data-delete-message="هذه المجموعة تتبع لها جلسات مراجعة وملاحظات وملحقاتها، وسيتم حذفها مع المجموعة بنظام الحذف المؤقت. هل تريد المتابعة؟">
                                @csrf
                                @method('DELETE')
                                <button class="rounded-md bg-rose-600 px-4 py-2 text-sm font-bold text-white hover:bg-rose-500">حذف المجموعة</button>
                            </form>
                        @endif
                    </div>

                    <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                        <h2 class="text-xl font-extrabold text-slate-950">جلسات المراجعة القادمة</h2>
                        <div class="mt-5 space-y-3">
                            @forelse ($group->sessions as $session)
                                <div class="flex flex-col gap-3 rounded-md border border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between">
                                    <div class="flex-1">
                                        <p class="font-extrabold text-slate-950">{{ $session->title }}</p>
                                        <p class="mt-1 text-sm text-slate-600">{{ $session->session_date->format('Y-m-d') }} - {{ substr($session->session_time, 0, 5) }}</p>
                                        @if($session->agenda)
                                            <p class="mt-2 text-sm text-slate-500">{{ $session->agenda }}</p>
                                        @endif
                                        @if($canManageGroup)
                                            <form method="POST" action="{{ route('sessions.update', $session) }}" class="mt-4 grid gap-3 border-t border-slate-100 pt-4 md:grid-cols-2">
                                                @csrf
                                                @method('PATCH')
                                                <input name="title" value="{{ old('title', $session->title) }}" class="w-full rounded-md border-slate-200 text-sm md:col-span-2" placeholder="عنوان الجلسة" required>
                                                <input name="session_date" type="date" value="{{ old('session_date', $session->session_date->format('Y-m-d')) }}" class="w-full rounded-md border-slate-200 text-sm" required>
                                                <input name="session_time" type="time" value="{{ old('session_time', substr($session->session_time, 0, 5)) }}" class="w-full rounded-md border-slate-200 text-sm" required>
                                                <textarea name="agenda" rows="2" class="w-full rounded-md border-slate-200 text-sm md:col-span-2" placeholder="محاور المراجعة">{{ old('agenda', $session->agenda) }}</textarea>
                                                <button class="rounded-md bg-cyan-600 px-3 py-2 text-xs font-bold text-white md:w-fit">تحديث الجلسة</button>
                                            </form>
                                        @endif
                                    </div>
                                    @if(auth()->user()->isAdmin() || $session->creator_id === auth()->id())
                                        <form method="POST" action="{{ route('sessions.destroy', $session) }}" class="js-delete-form" data-delete-message="هل تريد حذف الجلسة؟">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-md bg-slate-100 px-3 py-2 text-xs font-bold text-rose-700">حذف</button>
                                        </form>
                                    @endif
                                </div>
                            @empty
                                <p class="rounded-md border border-dashed border-slate-200 p-5 text-center text-sm text-slate-500">لم تتم إضافة جلسات بعد.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                        <h2 class="text-xl font-extrabold text-slate-950">الملاحظات الدراسية</h2>
                        <div class="mt-5 grid gap-4 md:grid-cols-2">
                            @forelse ($group->notes as $note)
                                <article class="rounded-md border border-slate-200 p-4">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <h3 class="font-extrabold text-slate-950">{{ $note->title }}</h3>
                                            <p class="mt-1 text-xs font-bold text-slate-500">{{ $note->user->name }} - {{ $note->created_at->format('Y-m-d') }}</p>
                                        </div>
                                        @if(auth()->user()->isAdmin() || $note->user_id === auth()->id())
                                            <form method="POST" action="{{ route('notes.destroy', $note) }}" class="js-delete-form" data-delete-message="هل تريد حذف الملاحظة؟">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-xs font-bold text-rose-700">حذف</button>
                                            </form>
                                        @endif
                                    </div>
                                    <p class="mt-3 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $note->content }}</p>
                                    @if($canManageGroup)
                                        <form method="POST" action="{{ route('notes.update', $note) }}" class="mt-4 space-y-3 border-t border-slate-100 pt-4">
                                            @csrf
                                            @method('PATCH')
                                            <input name="title" value="{{ old('title', $note->title) }}" class="w-full rounded-md border-slate-200 text-sm" placeholder="عنوان الملاحظة" required>
                                            <textarea name="content" rows="4" class="w-full rounded-md border-slate-200 text-sm" placeholder="اكتب الملاحظة الدراسية هنا" required>{{ old('content', $note->content) }}</textarea>
                                            <button class="rounded-md bg-cyan-600 px-3 py-2 text-xs font-bold text-white">تحديث الملاحظة</button>
                                        </form>
                                    @endif
                                </article>
                            @empty
                                <p class="rounded-md border border-dashed border-slate-200 p-5 text-center text-sm text-slate-500 md:col-span-2">لا توجد ملاحظات بعد.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                        <h2 class="text-xl font-extrabold text-slate-950">ملفات المجموعة</h2>
                        <div class="mt-5 space-y-3">
                            @forelse ($group->files as $file)
                                <div class="flex flex-col gap-3 rounded-md border border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between">
                                    <div>
                                        <h3 class="font-extrabold text-slate-950">{{ $file->title ?: $file->original_name }}</h3>
                                        <p class="mt-1 text-xs font-bold text-slate-500">
                                            {{ $file->user->name }} - {{ $file->created_at->format('Y-m-d') }} - {{ $file->formattedSize() }}
                                        </p>
                                        @if($file->title)
                                            <p class="mt-2 text-sm text-slate-500">{{ $file->original_name }}</p>
                                        @endif
                                    </div>
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('files.download', $file) }}" class="rounded-md bg-cyan-600 px-3 py-2 text-xs font-bold text-white hover:bg-cyan-500">تحميل</a>
                                        @if(auth()->user()->isAdmin() || $file->user_id === auth()->id() || $group->creator_id === auth()->id())
                                            <form method="POST" action="{{ route('files.destroy', $file) }}" class="js-delete-form" data-delete-message="هل تريد حذف الملف؟">
                                                @csrf
                                                @method('DELETE')
                                                <button class="rounded-md bg-slate-100 px-3 py-2 text-xs font-bold text-rose-700">حذف</button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <p class="rounded-md border border-dashed border-slate-200 p-5 text-center text-sm text-slate-500">لا توجد ملفات مشتركة بعد.</p>
                            @endforelse
                        </div>
                    </div>
                </section>

                <aside class="space-y-6">
                    <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                        <h2 class="text-lg font-extrabold text-slate-950">أعضاء المجموعة</h2>
                        <div class="mt-4 space-y-2">
                            @foreach ($group->members as $member)
                                <div class="flex items-center gap-3 rounded-md bg-slate-50 p-3">
                                    <span class="grid h-9 w-9 place-items-center rounded-md bg-cyan-100 text-sm font-black text-cyan-800">{{ mb_substr($member->name, 0, 1) }}</span>
                                    <div>
                                        <p class="text-sm font-bold text-slate-950">{{ $member->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $member->role === 'admin' ? 'مدير' : 'طالب' }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    @if($joined || auth()->user()->isAdmin())
                        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                            <h2 class="text-lg font-extrabold text-slate-950">إضافة جلسة مراجعة</h2>
                            <form method="POST" action="{{ route('sessions.store', $group) }}" class="mt-4 space-y-3">
                                @csrf
                                <input name="title" class="w-full rounded-md border-slate-200 text-sm" placeholder="عنوان الجلسة" required>
                                <div class="grid grid-cols-2 gap-3">
                                    <input name="session_date" type="date" class="w-full rounded-md border-slate-200 text-sm" required>
                                    <input name="session_time" type="time" class="w-full rounded-md border-slate-200 text-sm" required>
                                </div>
                                <textarea name="agenda" rows="3" class="w-full rounded-md border-slate-200 text-sm" placeholder="محاور المراجعة"></textarea>
                                <button class="w-full rounded-md bg-cyan-600 px-4 py-2 text-sm font-bold text-white hover:bg-cyan-500">حفظ الجلسة</button>
                            </form>
                        </div>

                        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                            <h2 class="text-lg font-extrabold text-slate-950">إضافة ملاحظة</h2>
                            <form method="POST" action="{{ route('notes.store', $group) }}" class="mt-4 space-y-3">
                                @csrf
                                <input name="title" class="w-full rounded-md border-slate-200 text-sm" placeholder="عنوان الملاحظة" required>
                                <textarea name="content" rows="5" class="w-full rounded-md border-slate-200 text-sm" placeholder="اكتب الملاحظة الدراسية هنا" required></textarea>
                                <button class="w-full rounded-md bg-cyan-600 px-4 py-2 text-sm font-extrabold text-white hover:bg-cyan-500">نشر الملاحظة</button>
                            </form>
                        </div>

                        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                            <h2 class="text-lg font-extrabold text-slate-950">رفع ملف</h2>
                            <form method="POST" action="{{ route('files.store', $group) }}" enctype="multipart/form-data" class="mt-4 space-y-3">
                                @csrf
                                <input name="title" class="w-full rounded-md border-slate-200 text-sm" placeholder="عنوان اختياري للملف">
                                <input name="file" type="file" class="w-full rounded-md border border-slate-200 bg-white p-2 text-sm" required>
                                <p class="text-xs leading-5 text-slate-500">الحد الأقصى 10 م.ب. الأنواع المدعومة: PDF، Word، PowerPoint، Excel، صور، نصوص، وملفات مضغوطة.</p>
                                <button class="w-full rounded-md bg-cyan-600 px-4 py-2 text-sm font-extrabold text-white hover:bg-cyan-500">رفع ومشاركة</button>
                            </form>
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
