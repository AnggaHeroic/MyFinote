export function initConfirmDialog() {
    const modal =
        document.getElementById('confirmationModal');
    if (!modal) return;
    const overlay =
        document.getElementById('confirmationOverlay');
    const closeButton =
        document.getElementById('confirmationClose');
    const cancelButton =
        document.getElementById('confirmationCancel');
    const confirmButton =
        document.getElementById('confirmationConfirm');
    const title =
        document.getElementById('confirmationTitle');
    const message =
        document.getElementById('confirmationMessage');
    let targetForm = null;

    function open(button) {
        targetForm = button.closest('form');
        title.textContent =
            button.dataset.confirmTitle ??
            'Confirmation';
        message.textContent =
            button.dataset.confirmMessage ??
            'Are you sure?';
        confirmButton.textContent =
            button.dataset.confirmButton ??
            'Confirm';
        confirmButton.classList.remove(
            'bg-red-500',
            'hover:bg-red-600',
            'bg-emerald-500',
            'hover:bg-emerald-600'
        );

        if (
            button.dataset.confirmType ===
            'danger'
        ) {
            confirmButton.classList.add(
                'bg-red-500',
                'hover:bg-red-600'
            );

        } else {
            confirmButton.classList.add(
                'bg-emerald-500',
                'hover:bg-emerald-600'
            );

        }
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function close() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        targetForm = null;
    }

    document
        .querySelectorAll('[data-confirm]')
        .forEach(button => {
            button.addEventListener(
                'click',
                () => open(button)
            );
        });
        
    overlay?.addEventListener(
        'click',
        close
    );
    closeButton?.addEventListener(
        'click',
        close
    );
    cancelButton?.addEventListener(
        'click',
        close
    );
    confirmButton?.addEventListener(
        'click',
        () => {
            if (!targetForm) return;
            const form = targetForm;
            close();
            form.requestSubmit();
        }
    );

    document.addEventListener(
        'keydown',
        (event) => {
            if (
                event.key === 'Escape' &&
                !modal.classList.contains('hidden')
            ) {
                close();
            }
        }
    );
}