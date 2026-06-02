<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-extrabold text-slate-950">تسجيل الدخول</h1>
        <p class="mt-2 text-sm text-slate-500">ادخل إلى مجموعاتك وجلسات المراجعة القادمة.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" value="البريد الإلكتروني" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="كلمة المرور" />
            <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <label for="remember_me" class="inline-flex items-center">
            <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-cyan-600 shadow-sm focus:ring-cyan-500" name="remember">
            <span class="me-2 text-sm text-slate-600">تذكرني</span>
        </label>

        <div class="flex items-center justify-between gap-3">
            @if (Route::has('password.request'))
                <a class="text-sm font-bold text-slate-600 hover:text-slate-950" href="{{ route('password.request') }}">نسيت كلمة المرور؟</a>
            @endif

            <x-primary-button>دخول</x-primary-button>
        </div>

        <p class="text-center text-sm text-slate-500">
            لا تملك حساباً؟
            <a href="{{ route('register') }}" class="font-bold text-cyan-700">إنشاء حساب</a>
        </p>
    </form>
</x-guest-layout>
