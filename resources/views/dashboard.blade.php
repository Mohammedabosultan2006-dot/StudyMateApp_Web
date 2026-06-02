<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-bold text-cyan-700">أهلاً {{ auth()->user()->name }}</p>
                <h1 class="mt-1 text-2xl font-extrabold">لوحة إدارة الدراسة الجماعية</h1>
            </div>
            <a href="{{ route('groups.index') }}" class="inline-flex items-center justify-center rounded-md bg-cyan-600 px-4 py-2 text-sm font-bold text-white hover:bg-cyan-500">
                استكشف المجموعات
            </a>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-md border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">{{ session('status') }}</div>
            @endif

            <div class="grid gap-4 md:grid-cols-5">
                @foreach ([['مجموعاتي', $stats['groups']], ['جلسات قادمة', $stats['sessions']], ['ملاحظات', $stats['notes']], ['ملفات', $stats['files']], ['كل المجموعات', $stats['available']]] as [$label, $value])
                    <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                        <p class="text-sm text-slate-500">{{ $label }}</p>
                        <p class="mt-3 text-3xl font-extrabold text-slate-950">{{ $value }}</p>
                    </div>
                @endforeach
            </div>

            @if ($adminStats)
                <div class="mt-6 rounded-lg border border-cyan-200 bg-cyan-50 p-5 text-slate-950">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 class="text-lg font-bold">ملخص المدير</h2>
                            <p class="mt-1 text-sm text-cyan-800">مراقبة سريعة لنشاط النظام والبيانات الأساسية.</p>
                        </div>
                        <a href="{{ route('admin.index') }}" class="rounded-md bg-cyan-600 px-4 py-2 text-sm font-bold text-white">فتح لوحة الإدارة</a>
                    </div>
                    <div class="mt-5 grid gap-3 sm:grid-cols-4">
                        @foreach ([['المستخدمون', $adminStats['users']], ['المجموعات', $adminStats['groups']], ['الجلسات', $adminStats['sessions']], ['الملفات', $adminStats['files']]] as [$label, $value])
                            <div class="rounded-md bg-white p-4">
                                <p class="text-sm text-cyan-800">{{ $label }}</p>
                                <p class="mt-2 text-2xl font-extrabold">{{ $value }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="mt-8 grid gap-6 lg:grid-cols-3">
                <section class="lg:col-span-2">
                    <div class="mb-4 flex items-center justify-between">
                        <h2 class="text-xl font-extrabold text-slate-950">مجموعاتي الدراسية</h2>
                        <a href="{{ route('groups.index') }}" class="text-sm font-bold text-cyan-700">عرض الكل</a>
                    </div>
                    <div class="grid gap-4 md:grid-cols-2">
                        @forelse ($myGroups as $group)
                            <a href="{{ route('groups.show', $group) }}" class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                                <p class="text-sm font-bold text-cyan-700">{{ $group->subject }}</p>
                                <h3 class="mt-2 text-lg font-extrabold text-slate-950">{{ $group->name }}</h3>
                                <p class="mt-3 line-clamp-2 text-sm text-slate-600">{{ $group->description ?: 'لا يوجد وصف بعد.' }}</p>
                                <div class="mt-5 flex flex-wrap gap-2 text-xs font-bold text-slate-600">
                                    <span class="rounded-md bg-slate-100 px-3 py-1">{{ $group->members_count }} عضو</span>
                                    <span class="rounded-md bg-slate-100 px-3 py-1">{{ $group->sessions_count }} جلسة</span>
                                    <span class="rounded-md bg-slate-100 px-3 py-1">{{ $group->notes_count }} ملاحظة</span>
                                    <span class="rounded-md bg-slate-100 px-3 py-1">{{ $group->files_count }} ملف</span>
                                </div>
                            </a>
                        @empty
                            <div class="rounded-lg border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500 md:col-span-2">
                                لم تنضم لأي مجموعة بعد. ابدأ بإنشاء مجموعة أو انضم لمجموعة موجودة.
                            </div>
                        @endforelse
                    </div>
                </section>

                <section>
                    <h2 class="mb-4 text-xl font-extrabold text-slate-950">الجلسات القادمة</h2>
                    <div class="space-y-3">
                        @forelse ($upcomingSessions as $session)
                            <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                                <p class="text-sm font-bold text-cyan-700">{{ $session->group->name }}</p>
                                <h3 class="mt-1 font-extrabold text-slate-950">{{ $session->title }}</h3>
                                <p class="mt-2 text-sm text-slate-600">{{ $session->session_date->format('Y-m-d') }} - {{ substr($session->session_time, 0, 5) }}</p>
                            </div>
                        @empty
                            <div class="rounded-lg border border-dashed border-slate-300 bg-white p-6 text-center text-sm text-slate-500">لا توجد جلسات قادمة حالياً.</div>
                        @endforelse
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
