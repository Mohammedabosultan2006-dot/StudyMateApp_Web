<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <p class="text-sm font-bold text-cyan-700">مساحة التعاون</p>
            <h1 class="text-2xl font-extrabold">المجموعات الدراسية</h1>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-md border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-md border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="grid gap-6 lg:grid-cols-3">
                <section class="lg:col-span-2">
                    <form method="GET" action="{{ route('groups.index') }}" class="mb-5 flex gap-3">
                        <input name="search" value="{{ request('search') }}" class="w-full rounded-md border-slate-200 text-sm" placeholder="ابحث باسم المجموعة أو المادة أو المستوى">
                        <button class="rounded-md bg-cyan-600 px-5 py-2 text-sm font-bold text-white hover:bg-cyan-500">بحث</button>
                    </form>

                    <div class="grid gap-4 md:grid-cols-2">
                        @forelse ($groups as $group)
                            @php($joined = $group->members->contains(auth()->user()) || $group->creator_id === auth()->id())
                            <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="text-sm font-bold text-cyan-700">{{ $group->subject }}</p>
                                        <h2 class="mt-2 text-xl font-extrabold text-slate-950">{{ $group->name }}</h2>
                                    </div>
                                    <span class="rounded-md bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">{{ $group->level ?: 'عام' }}</span>
                                </div>
                                <p class="mt-3 min-h-12 text-sm leading-6 text-slate-600">{{ $group->description ?: 'مجموعة مفتوحة للتعاون ومراجعة المادة.' }}</p>
                                <div class="mt-5 flex flex-wrap gap-2 text-xs font-bold text-slate-600">
                                    <span class="rounded-md bg-slate-100 px-3 py-1">{{ $group->members_count }} / {{ $group->max_members }} عضو</span>
                                    <span class="rounded-md bg-slate-100 px-3 py-1">{{ $group->sessions_count }} جلسة</span>
                                    <span class="rounded-md bg-slate-100 px-3 py-1">{{ $group->notes_count }} ملاحظة</span>
                                </div>
                                <div class="mt-5 flex gap-2">
                                    <a href="{{ route('groups.show', $group) }}" class="flex-1 rounded-md border border-slate-200 px-4 py-2 text-center text-sm font-bold text-slate-700 hover:bg-slate-50">التفاصيل</a>
                                    @unless ($joined)
                                        <form method="POST" action="{{ route('groups.join', $group) }}" class="flex-1">
                                            @csrf
                                            <button class="w-full rounded-md bg-cyan-600 px-4 py-2 text-sm font-bold text-white hover:bg-cyan-500">انضمام</button>
                                        </form>
                                    @else
                                        <span class="flex-1 rounded-md bg-emerald-50 px-4 py-2 text-center text-sm font-bold text-emerald-700">مشترك</span>
                                    @endunless
                                </div>
                            </article>
                        @empty
                            <div class="rounded-lg border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500 md:col-span-2">لا توجد مجموعات مطابقة للبحث.</div>
                        @endforelse
                    </div>

                    <div class="mt-6">
                        {{ $groups->links() }}
                    </div>
                </section>

                <aside class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="text-xl font-extrabold text-slate-950">إنشاء مجموعة جديدة</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-600">ابدأ مساحة مراجعة للطلاب، ثم أضف الجلسات والملاحظات داخلها.</p>
                    <form method="POST" action="{{ route('groups.store') }}" class="mt-5 space-y-4">
                        @csrf
                        <div>
                            <label class="text-sm font-bold text-slate-700">اسم المجموعة</label>
                            <input name="name" value="{{ old('name') }}" class="mt-1 w-full rounded-md border-slate-200 text-sm" required>
                        </div>
                        <div>
                            <label class="text-sm font-bold text-slate-700">المادة</label>
                            <input name="subject" value="{{ old('subject') }}" class="mt-1 w-full rounded-md border-slate-200 text-sm" required>
                        </div>
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label class="text-sm font-bold text-slate-700">المستوى</label>
                                <input name="level" value="{{ old('level') }}" class="mt-1 w-full rounded-md border-slate-200 text-sm" placeholder="سنة أولى">
                            </div>
                            <div>
                                <label class="text-sm font-bold text-slate-700">عدد الأعضاء</label>
                                <input name="max_members" type="number" min="2" max="80" value="{{ old('max_members', 12) }}" class="mt-1 w-full rounded-md border-slate-200 text-sm" required>
                            </div>
                        </div>
                        <div>
                            <label class="text-sm font-bold text-slate-700">مكان اللقاء</label>
                            <input name="meeting_place" value="{{ old('meeting_place') }}" class="mt-1 w-full rounded-md border-slate-200 text-sm" placeholder="المكتبة / Zoom">
                        </div>
                        <div>
                            <label class="text-sm font-bold text-slate-700">وصف مختصر</label>
                            <textarea name="description" rows="4" class="mt-1 w-full rounded-md border-slate-200 text-sm">{{ old('description') }}</textarea>
                        </div>
                        <button class="w-full rounded-md bg-cyan-600 px-4 py-3 text-sm font-extrabold text-white hover:bg-cyan-500">إنشاء المجموعة</button>
                    </form>
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
