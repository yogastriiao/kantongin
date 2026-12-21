document.addEventListener('DOMContentLoaded', function () {
    var toast = document.getElementById('toast');
    var toastTimer;
    function showToast(message) {
        if (!toast) return;
        toast.textContent = message;
        toast.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () { toast.classList.remove('show'); }, 4200);
    }

    var sidebar = document.getElementById('sidebar');
    var menuToggle = document.querySelector('.menu-toggle');
    if (sidebar && menuToggle) {
        menuToggle.addEventListener('click', function () {
            var isOpen = sidebar.classList.toggle('open');
            menuToggle.setAttribute('aria-expanded', String(isOpen));
        });
        document.addEventListener('click', function (event) {
            if (!sidebar.contains(event.target) && !menuToggle.contains(event.target)) {
                sidebar.classList.remove('open');
                menuToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    var modal = document.getElementById('pocket-modal');
    document.querySelectorAll('[data-open-modal]').forEach(function (button) {
        button.addEventListener('click', function () {
            modal.hidden = false;
            modal.querySelector('input').focus();
        });
    });
    if (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal || event.target.closest('[data-close-modal]')) modal.hidden = true;
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') modal.hidden = true;
        });
    }

    var categorySelect = document.getElementById('category-select');
    if (categorySelect) {
        var categories = JSON.parse(categorySelect.dataset.categories);
        document.querySelectorAll('input[name="type"]').forEach(function (radio) {
            radio.addEventListener('change', function () {
                categorySelect.replaceChildren();
                var placeholder = new Option('Pilih kategori', '');
                categorySelect.appendChild(placeholder);
                categories.filter(function (category) {
                    return category.type === radio.value;
                }).forEach(function (category) {
                    var option = document.createElement('option');
                    option.value = category.id_category;
                    option.textContent = category.name_category;
                    categorySelect.appendChild(option);
                });
            });
        });
    }

    document.querySelectorAll('[data-confirm-delete]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.confirm('Hapus transaksi ini? Saldo pocket akan dihitung ulang.')) event.preventDefault();
        });
    });

    document.querySelectorAll('.demo-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            if (!form.reportValidity()) return;
            var amount = form.querySelector('[name="amount"]');
            var pocketName = form.querySelector('[name="pocket-name"]');
            if (amount) {
                var formatted = new Intl.NumberFormat('id-ID').format(Number(amount.value));
                showToast('Pratinjau: Rp' + formatted + ' · ' + form.querySelector('[name="category"]').value + '. Data tidak disimpan.');
            } else if (pocketName) {
                showToast('Pratinjau pocket: ' + pocketName.value + '. Data tidak disimpan.');
            } else {
                showToast('Pratinjau valid. Data tidak disimpan.');
            }
            if (modal) modal.hidden = true;
        });
    });
    document.querySelectorAll('[data-demo-action]').forEach(function (button) {
        button.addEventListener('click', function () {
            showToast(button.dataset.demoAction + ' tersedia setelah backend dibuat.');
        });
    });

});
