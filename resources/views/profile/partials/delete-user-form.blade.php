<section class="space-y-6">
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            حذف الحساب
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            عند حذف الحساب ستُحذف جميع البيانات المرتبطة به نهائياً.
        </p>
    </header>

    <x-danger-button type="button" data-bs-toggle="modal" data-bs-target="#confirmUserDeletionModal">
        حذف الحساب
    </x-danger-button>

    <div class="modal fade" id="confirmUserDeletionModal" tabindex="-1" aria-labelledby="confirmUserDeletionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="{{ route('profile.destroy') }}" class="modal-content text-right">
                @csrf
                @method('delete')

                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="confirmUserDeletionModalLabel">هل أنت متأكد من حذف الحساب؟</h5>
                    <button type="button" class="btn-close ms-0" data-bs-dismiss="modal" aria-label="إلغاء"></button>
                </div>

                <div class="modal-body">
                    <p class="text-sm text-gray-600">
                        هذا الإجراء نهائي. أدخل كلمة المرور لتأكيد حذف الحساب بشكل دائم.
                    </p>

                    <div class="mt-4">
                        <x-input-label for="password" value="كلمة المرور" class="sr-only" />

                        <x-text-input
                            id="password"
                            name="password"
                            type="password"
                            class="mt-1 block w-full"
                            placeholder="كلمة المرور"
                        />

                        <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-danger">حذف الحساب</button>
                </div>
            </form>
        </div>
    </div>

    @if ($errors->userDeletion->isNotEmpty())
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const modalElement = document.getElementById('confirmUserDeletionModal');

                if (modalElement && window.bootstrap) {
                    bootstrap.Modal.getOrCreateInstance(modalElement).show();
                }
            });
        </script>
    @endif
</section>
