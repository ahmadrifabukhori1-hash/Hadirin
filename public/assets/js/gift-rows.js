(function () {
    'use strict';

    var container = document.getElementById('gift-rows');
    var addButton = document.getElementById('add-gift');
    if (!container || !addButton) return;

    var inputClass = 'w-full rounded-lg border border-stone-300 px-3 py-3 text-base focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100';
    var index = 0;

    function field(name, labelText, type, value, extra) {
        var wrap = document.createElement('div');
        wrap.setAttribute('data-field', name);

        var label = document.createElement('label');
        label.className = 'mb-1 block text-xs font-medium text-stone-600';
        label.textContent = labelText;

        var input = document.createElement('input');
        input.type = type;
        input.className = inputClass;
        input.value = value || '';
        if (extra) Object.keys(extra).forEach(function (key) { input.setAttribute(key, extra[key]); });

        wrap.appendChild(label);
        wrap.appendChild(input);

        return { wrap: wrap, input: input };
    }

    function addRow(data) {
        data = data || {};
        var i = index++;
        var prefix = 'gifts[' + i + ']';

        var row = document.createElement('div');
        row.className = 'rounded-xl bg-stone-50 p-3 ring-1 ring-stone-200';

        // Jenis + tombol hapus baris
        var head = document.createElement('div');
        head.className = 'mb-3 flex items-end gap-2';

        var typeWrap = document.createElement('div');
        typeWrap.className = 'flex-1';
        var typeLabel = document.createElement('label');
        typeLabel.className = 'mb-1 block text-xs font-medium text-stone-600';
        typeLabel.textContent = 'Jenis';
        var select = document.createElement('select');
        select.name = prefix + '[gift_type]';
        select.className = inputClass;
        [['money', 'Uang'], ['item', 'Barang'], ['other', 'Lainnya']].forEach(function (opt) {
            var option = document.createElement('option');
            option.value = opt[0];
            option.textContent = opt[1];
            select.appendChild(option);
        });
        select.value = data.gift_type || 'money';
        typeWrap.appendChild(typeLabel);
        typeWrap.appendChild(select);

        var remove = document.createElement('button');
        remove.type = 'button';
        remove.textContent = 'Hapus';
        remove.className = 'rounded-lg bg-red-50 px-3 py-3 text-xs font-semibold text-red-700 hover:bg-red-100';
        remove.addEventListener('click', function () { row.remove(); });

        head.appendChild(typeWrap);
        head.appendChild(remove);

        // Kolom per jenis
        var amount = field('money', 'Nominal (Rp)', 'number', data.amount, { min: '1', step: '1', inputmode: 'numeric' });
        amount.input.name = prefix + '[amount]';

        var itemName = field('item', 'Nama barang (tulis beserta jumlahnya)', 'text', data.item_name, { maxlength: '150', placeholder: 'Contoh: Beras 5 kg, Mie 2' });
        itemName.input.name = prefix + '[item_name]';
        itemName.input.setAttribute('autocomplete', 'off');
        itemName.input.setAttribute('data-suggest', 'items');

        var desc = field('other', 'Deskripsi', 'text', data.description);
        desc.input.name = prefix + '[description]';

        var body = document.createElement('div');
        body.className = 'grid grid-cols-1 gap-3 sm:grid-cols-3';
        [amount, itemName, desc].forEach(function (f) { body.appendChild(f.wrap); });

        function refresh() {
            var type = select.value;
            body.querySelectorAll('[data-field]').forEach(function (wrap) {
                var show = wrap.getAttribute('data-field') === type;
                wrap.classList.toggle('hidden', !show);
                // Kolom tersembunyi tidak ikut terkirim.
                wrap.querySelector('input').disabled = !show;
            });
        }

        select.addEventListener('change', refresh);
        refresh();

        row.appendChild(head);
        row.appendChild(body);
        container.appendChild(row);
    }

    addButton.addEventListener('click', function () { addRow(); });

    // Isi ulang baris jika form dikembalikan karena error.
    try {
        var old = JSON.parse(container.getAttribute('data-old') || '[]');
        if (Array.isArray(old)) old.forEach(addRow);
    } catch (e) { /* abaikan */ }
})();
