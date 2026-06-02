<div class="modal fade" id="deleteConfirmationModal" tabindex="-1" aria-labelledby="deleteConfirmationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-right">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="deleteConfirmationModalLabel">تأكيد الحذف</h5>
                <button type="button" class="btn-close ms-0" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0" id="deleteConfirmationModalMessage">هل أنت متأكد من الحذف؟</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-danger" id="deleteConfirmationSubmit">تأكيد الحذف</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const modalElement = document.getElementById('deleteConfirmationModal');
        const submitButton = document.getElementById('deleteConfirmationSubmit');
        const messageElement = document.getElementById('deleteConfirmationModalMessage');

        if (!modalElement || !submitButton || !window.bootstrap) {
            return;
        }

        const modal = new bootstrap.Modal(modalElement);
        let formToSubmit = null;

        document.querySelectorAll('form.js-delete-form').forEach((form) => {
            form.addEventListener('submit', (event) => {
                if (form.dataset.confirmed === 'true') {
                    return;
                }

                event.preventDefault();
                formToSubmit = form;
                messageElement.textContent = form.dataset.deleteMessage || 'هل أنت متأكد من الحذف؟';
                modal.show();
            });
        });

        submitButton.addEventListener('click', () => {
            if (!formToSubmit) {
                return;
            }

            formToSubmit.dataset.confirmed = 'true';
            formToSubmit.submit();
        });
    });
</script>
