(function () {
    'use strict';

    // ---- Sidebar mobile ----
    var sidebar = document.getElementById('sidebar');
    var overlay = document.getElementById('sidebar-overlay');
    var toggle = document.getElementById('menu-toggle');

    function setSidebar(open) {
        if (!sidebar || !overlay) return;
        sidebar.classList.toggle('-translate-x-full', !open);
        overlay.classList.toggle('hidden', !open);
    }

    if (toggle) toggle.addEventListener('click', function () { setSidebar(true); });
    if (overlay) overlay.addEventListener('click', function () { setSidebar(false); });

    // ---- Modal konfirmasi untuk form[data-confirm] ----
    var modal = document.getElementById('confirm-modal');
    var message = document.getElementById('confirm-message');
    var okBtn = document.getElementById('confirm-ok');
    var cancelBtn = document.getElementById('confirm-cancel');
    var pendingForm = null;

    function closeModal() {
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        pendingForm = null;
    }

    document.addEventListener('submit', function (event) {
        var form = event.target;
        var text = form.getAttribute && form.getAttribute('data-confirm');

        if (text && modal && !form.dataset.confirmed) {
            event.preventDefault();
            pendingForm = form;
            message.textContent = text;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            return;
        }

        // Loading state: cegah kirim ganda.
        var buttons = form.querySelectorAll('button[type="submit"]');
        buttons.forEach(function (button) {
            button.disabled = true;
            button.classList.add('opacity-60', 'cursor-not-allowed');
        });
    });

    if (okBtn) {
        okBtn.addEventListener('click', function () {
            if (!pendingForm) return;
            var form = pendingForm;
            form.dataset.confirmed = '1';
            closeModal();
            form.requestSubmit();
        });
    }

    if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
    if (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) closeModal();
        });
    }
})();
