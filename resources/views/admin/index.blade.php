<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-bold text-cyan-700">صلاحيات المدير</p>
            <h1 class="mt-1 text-2xl font-extrabold">لوحة إدارة النظام</h1>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-md border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">{{ session('status') }}</div>
            @endif

            <div class="grid gap-6 lg:grid-cols-3">
                <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
                    <h2 class="text-xl font-extrabold text-slate-950">إدارة المستخدمين</h2>
                    <div class="mt-5 overflow-x-auto">
                        <table class="w-full min-w-[620px] text-right text-sm">
                            <thead class="bg-slate-100 text-slate-600">
                                <tr>
                                    <th class="px-4 py-3">الاسم</th>
                                    <th class="px-4 py-3">البريد</th>
                                    <th class="px-4 py-3">الدور</th>
                                    <th class="px-4 py-3">المجموعات</th>
                                    <th class="px-4 py-3">إجراء</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($users as $user)
                                    <tr>
                                        <td class="px-4 py-3 font-bold text-slate-950">{{ $user->name }}</td>
                                        <td class="px-4 py-3 text-slate-600">{{ $user->email }}</td>
                                        <td class="px-4 py-3">{{ $user->role === 'admin' ? 'مدير' : 'طالب' }}</td>
                                        <td class="px-4 py-3">{{ $user->study_groups_count }}</td>
                                        <td class="px-4 py-3">
                                            @unless(auth()->id() === $user->id)
                                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="js-delete-form" data-delete-message="هل تريد حذف المستخدم؟">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="rounded-md bg-rose-50 px-3 py-1 text-xs font-bold text-rose-700">حذف</button>
                                                </form>
                                            @endunless
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-5">{{ $users->links() }}</div>
                </section>

                <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-xl font-extrabold text-slate-950">آخر المجموعات</h2>
                        <a href="{{ route('admin.groups.deleted') }}" class="rounded-md bg-rose-50 px-3 py-2 text-xs font-extrabold text-rose-700 hover:bg-rose-100">
                            المحذوفة {{ $deletedGroupsCount }}
                        </a>
                    </div>
                    <div class="mt-5 space-y-3">
                        @foreach ($groups as $group)
                            <div class="rounded-md border border-slate-200 p-4">
                                <a href="{{ route('groups.show', $group) }}" class="font-extrabold text-slate-950">{{ $group->name }}</a>
                                <p class="mt-1 text-sm text-slate-500">{{ $group->subject }} - {{ $group->creator->name }}</p>
                                <div class="mt-3 flex gap-2 text-xs font-bold text-slate-600">
                                    <span class="rounded-md bg-slate-100 px-2 py-1">{{ $group->members_count }} عضو</span>
                                    <span class="rounded-md bg-slate-100 px-2 py-1">{{ $group->sessions_count }} جلسة</span>
                                    <span class="rounded-md bg-slate-100 px-2 py-1">{{ $group->files_count }} ملف</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
