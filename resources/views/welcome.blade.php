<!DOCTYPE html>
<html lang="ar" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>StudyMate</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=cairo:400,500,600,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans bg-[#f6f8fb] text-slate-950">
        <main class="min-h-screen overflow-hidden">
            <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-6 sm:px-6 lg:px-8">
                <a href="/" class="inline-flex items-center gap-3">
                    <span class="grid h-11 w-11 place-items-center rounded-lg bg-teal-600 text-sm font-black text-white shadow-lg shadow-teal-600/20">SM</span>
                    <span class="text-xl font-extrabold tracking-normal">StudyMate</span>
                </a>
                <div class="flex items-center gap-2">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-md bg-teal-700 px-4 py-2 text-sm font-bold text-white shadow-sm hover:bg-teal-600">لوحة التحكم</a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-md px-4 py-2 text-sm font-bold text-slate-600 hover:bg-white">دخول</a>
                        <a href="{{ route('register') }}" class="rounded-md bg-teal-700 px-4 py-2 text-sm font-bold text-white shadow-sm hover:bg-teal-600">تسجيل</a>
                    @endauth
                </div>
            </nav>

            <section class="mx-auto max-w-5xl px-4 pb-14 pt-10 text-center sm:px-6 lg:px-8 lg:pb-20 lg:pt-16">
                <div class="mx-auto">
                    <p class="inline-flex rounded-md border border-teal-200 bg-white px-3 py-1 text-sm font-bold text-teal-700 shadow-sm">نظام إدارة مجموعات الدراسة</p>
                    <h1 class="mx-auto mt-6 max-w-3xl text-4xl font-extrabold leading-tight text-slate-950 sm:text-5xl">نظّم مجموعاتك، جلساتك، وملاحظاتك الدراسية في مكان واحد.</h1>
                    <p class="mx-auto mt-5 max-w-2xl text-lg leading-8 text-slate-600">منصة بسيطة تساعد الطلاب على إنشاء مجموعات دراسة، الانضمام لمجموعات أخرى، جدولة جلسات مراجعة، ومشاركة الملاحظات داخل المجموعة.</p>
                    <div class="mt-8 flex flex-wrap justify-center gap-3">
                        @auth
                            <a href="{{ route('groups.index') }}" class="rounded-md bg-teal-700 px-5 py-3 text-sm font-extrabold text-white shadow-lg shadow-teal-700/20 hover:bg-teal-600">إدارة المجموعات</a>
                        @else
                            <a href="{{ route('register') }}" class="rounded-md bg-teal-700 px-5 py-3 text-sm font-extrabold text-white shadow-lg shadow-teal-700/20 hover:bg-teal-600">ابدأ الآن</a>
                            <a href="{{ route('login') }}" class="rounded-md border border-slate-200 bg-white px-5 py-3 text-sm font-extrabold text-slate-700 shadow-sm hover:bg-slate-50">لدي حساب</a>
                        @endauth
                    </div>
                    <div class="mt-10 grid gap-3 sm:grid-cols-3">
                        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                            <p class="text-2xl font-extrabold text-teal-700">01</p>
                            <p class="mt-2 text-sm text-slate-600">إنشاء وانضمام للمجموعات</p>
                        </div>
                        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                            <p class="text-2xl font-extrabold text-indigo-600">02</p>
                            <p class="mt-2 text-sm text-slate-600">جلسات بتاريخ ووقت واضح</p>
                        </div>
                        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                            <p class="text-2xl font-extrabold text-amber-600">03</p>
                            <p class="mt-2 text-sm text-slate-600">ملاحظات مشتركة بين الأعضاء</p>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </body>
</html>
