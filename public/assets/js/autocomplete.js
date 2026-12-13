(function () {
    'use strict';

    // Autocomplete untuk input dengan atribut data-suggest="villages" atau "items".
    // Saran berasal dari riwayat ketikan user sendiri (endpoint di data-url), urut paling sering dipakai.
    //
    // Aturan:
    // - Ada >1 saran cocok  : hanya ditampilkan sebagai daftar.
    // - Hanya 1 saran cocok : sisa teks langsung diisikan (terseleksi, tinggal lanjut mengetik untuk menimpa).
    // - Jika user menghapus : isi otomatis dimatikan sampai kolom ditinggalkan; saran tetap tampil.
    var script = document.currentScript;
    var url = script ? script.getAttribute('data-url') : null;
    if (!url) return;

    var data = null;
    var loading = false;
    var active = null;
    var matches = [];
    var highlight = -1;
    var MAX_SHOWN = 6;

    var panel = document.createElement('ul');
    panel.setAttribute('role', 'listbox');
    panel.style.cssText = 'position:absolute;z-index:70;display:none;margin:4px 0 0;padding:4px;list-style:none;'
        + 'background:#fff;border:1px solid #d6d3d1;border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,.12);'
        + 'max-height:220px;overflow-y:auto;';
    document.body.appendChild(panel);

    function isTarget(el) {
        return el && el.matches && el.matches('input[data-suggest]');
    }

    function load() {
        if (data !== null || loading) return;
        loading = true;

        fetch(url, { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (response) { return response.ok ? response.json() : {}; })
            .then(function (json) { data = json || {}; })
            .catch(function () { data = {}; })
            .then(function () {
                loading = false;
                if (active) render(active);
            });
    }

    function listFor(input) {
        var key = input.getAttribute('data-suggest');
        return (data && Array.isArray(data[key])) ? data[key] : [];
    }

    function hide() {
        panel.style.display = 'none';
        panel.innerHTML = '';
        matches = [];
        highlight = -1;
    }

    function choose(text) {
        if (!active) return;
        active.value = text;
        var input = active;
        hide();
        input.focus();
        input.setSelectionRange(text.length, text.length);
    }

    function paintHighlight() {
        Array.prototype.forEach.call(panel.children, function (li, i) {
            li.style.background = i === highlight ? '#ecfdf5' : 'transparent';
        });
    }

    // Hitung saran yang diawali teks yang diketik, lalu tampilkan.
    function render(input) {
        var typed = input.value.toLowerCase();
        matches = [];

        if (typed.trim() !== '') {
            listFor(input).forEach(function (item) {
                var lower = item.toLowerCase();
                if (lower.indexOf(typed) === 0 && lower !== typed && matches.length < MAX_SHOWN) {
                    matches.push(item);
                }
            });
        }

        highlight = -1;
        panel.innerHTML = '';

        if (matches.length === 0) {
            panel.style.display = 'none';

            return;
        }

        matches.forEach(function (text) {
            var li = document.createElement('li');
            li.setAttribute('role', 'option');
            li.textContent = text;
            li.style.cssText = 'padding:10px 12px;border-radius:6px;font-size:15px;cursor:pointer;color:#292524;';
            // mousedown + preventDefault agar input tidak kehilangan fokus saat saran diketuk.
            li.addEventListener('mousedown', function (event) {
                event.preventDefault();
                choose(text);
            });
            panel.appendChild(li);
        });

        var rect = input.getBoundingClientRect();
        panel.style.left = (rect.left + window.scrollX) + 'px';
        panel.style.top = (rect.bottom + window.scrollY) + 'px';
        panel.style.width = rect.width + 'px';
        panel.style.display = 'block';
    }

    document.addEventListener('focusin', function (event) {
        if (!isTarget(event.target)) return;
        active = event.target;
        load();
    });

    document.addEventListener('focusout', function (event) {
        if (!isTarget(event.target)) return;
        // Isi otomatis aktif lagi saat user kembali ke kolom ini.
        delete event.target.dataset.suggestSuppress;
        hide();
    });

    document.addEventListener('input', function (event) {
        var input = event.target;
        if (!isTarget(input)) return;

        active = input;
        var type = event.inputType || '';

        if (type.indexOf('delete') === 0) {
            input.dataset.suggestSuppress = '1';
        }

        render(input);

        // Isi otomatis: hanya saat mengetik biasa, 1 saran cocok, kursor di akhir teks,
        // bukan saat sesudah menghapus, dan bukan saat IME sedang menyusun teks.
        var canFill = type.indexOf('insert') === 0
            && !event.isComposing
            && !input.dataset.suggestSuppress
            && matches.length === 1
            && input.selectionStart === input.value.length
            && input.selectionEnd === input.value.length;

        if (canFill) {
            var typedLength = input.value.length;
            var full = matches[0];
            input.value = full;
            input.setSelectionRange(typedLength, full.length);
            hide();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (!isTarget(event.target) || panel.style.display === 'none') return;

        if (event.key === 'ArrowDown') {
            event.preventDefault();
            highlight = (highlight + 1) % matches.length;
            paintHighlight();
        } else if (event.key === 'ArrowUp') {
            event.preventDefault();
            highlight = highlight <= 0 ? matches.length - 1 : highlight - 1;
            paintHighlight();
        } else if (event.key === 'Enter' && highlight >= 0) {
            event.preventDefault();
            choose(matches[highlight]);
        } else if (event.key === 'Escape') {
            hide();
        }
    });
})();
