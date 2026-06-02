<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        شكراً لتسجيلك. قبل البدء، يرجى توثيق بريدك الإلكتروني عبر الرابط الذي أرسلناه لك. إذا لم تصلك الرسالة يمكننا إرسال رابط جديد.
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600">
            تم إرسال رابط توثيق جديد إلى البريد الإلكتروني الذي استخدمته في التسجيل.
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    إعادة إرسال رسالة التوثيق
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                تسجيل الخروج
            </button>
        </form>
    </div>
</x-guest-layout>
