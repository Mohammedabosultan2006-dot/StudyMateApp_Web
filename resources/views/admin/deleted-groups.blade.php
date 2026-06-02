<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-bold text-rose-700">مدير النظام فقط</p>
                <h1 class="mt-1 text-2xl font-extrabold">المجموعات المحذوفة</h1>
            </div>
            <a href="{{ route('admin.index') }}" class="rounded-md border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-700 hover:bg-slate-50">العودة للإدارة</a>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-md border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">{{ session('status') }}</div>
            @endif

            <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] text-right text-sm">
                        <thead class="bg-slate-100 text-slate-600">
                            <tr>
                                <th class="px-4 py-3">المجموعة</th>
                                <th class="px-4 py-3">المادة</th>
                                <th class="px-4 py-3">المنشئ</th>
                                <th class="px-4 py-3">المحتوى المرتبط</th>
                                <th class="px-4 py-3">تاريخ الحذف</th>
                                <th class="px-4 py-3">إجراء</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($groups as $group)
                                <tr>
                                    <td class="px-4 py-3 font-extrabold text-slate-950">{{ $group->name }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ $group->subject }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ $group->creator?->name ?: 'غير معروف' }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-wrap gap-2 text-xs font-bold text-slate-600">
                                            <span class="rounded-md bg-slate-100 px-2 py-1">{{ $group->members_count }} عضو</span>
                                            <span class="rounded-md bg-slate-100 px-2 py-1">{{ $group->sessions_count }} جلسة</span>
                                            <span class="rounded-md bg-slate-100 px-2 py-1">{{ $group->notes_count }} ملاحظة</span>
                                            <span class="rounded-md bg-slate-100 px-2 py-1">{{ $group->files_count }} ملف</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-slate-600">{{ $group->deleted_at?->format('Y-m-d H:i') }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-wrap gap-2">
                                            <form method="POST" action="{{ route('admin.groups.restore', $group->id) }}">
                                                @csrf
                                                <button class="rounded-md bg-emerald-600 px-3 py-2 text-xs font-bold text-white hover:bg-emerald-500">استرجاع</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.groups.force-destroy', $group->id) }}" class="js-delete-form" data-delete-message="سيتم حذف المجموعة نهائياً مع جلساتها وملاحظاتها وملحقاتها، ولا يمكن استرجاعها. هل تريد المتابعة؟">
                                                @csrf
                                                @method('DELETE')
                                                <button class="rounded-md bg-rose-600 px-3 py-2 text-xs font-bold text-white hover:bg-rose-500">حذف نهائي</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-slate-500">لا توجد مجموعات محذوفة حالياً.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-5">{{ $groups->links() }}</div>
            </section>
        </div>
    </div>
</x-app-layout>
