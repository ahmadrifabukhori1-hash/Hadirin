<?php
$valType   = old('gift_type', $gift?->gift_type ?? 'money');
$valAmount = old('amount', $gift && $gift->amount !== null ? (string) (float) $gift->amount : '');
$valItem   = old('item_name', $gift?->item_name ?? '');
$valDesc   = old('description', $gift?->description ?? '');
$inputClass = 'w-full rounded-lg border border-stone-300 px-4 py-3 text-base focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100';
?>
<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?><?= esc($title) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<a href="<?= site_url('guests/' . $guest->id) ?>" class="text-sm text-emerald-800 hover:underline">&larr; <?= esc($guest->name) ?></a>
<h1 class="mb-6 mt-2 text-2xl font-bold"><?= esc($title) ?></h1>

<form action="<?= $action ?>" method="post" class="max-w-xl space-y-4 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200 sm:p-6">
    <?= csrf_field() ?>

    <div>
        <label for="gift_type" class="mb-1 block text-sm font-medium">Jenis pemberian</label>
        <select id="gift_type" name="gift_type" class="<?= $inputClass ?>">
            <option value="money" <?= $valType === 'money' ? 'selected' : '' ?>>Uang</option>
            <option value="item" <?= $valType === 'item' ? 'selected' : '' ?>>Barang</option>
            <option value="other" <?= $valType === 'other' ? 'selected' : '' ?>>Lainnya</option>
        </select>
    </div>

    <div data-field="money">
        <label for="amount" class="mb-1 block text-sm font-medium">Nominal (Rp)</label>
        <input type="number" id="amount" name="amount" value="<?= esc($valAmount) ?>" min="1" step="1" inputmode="numeric" class="<?= $inputClass ?>">
    </div>

    <div data-field="item">
        <label for="item_name" class="mb-1 block text-sm font-medium">Nama barang (tulis beserta jumlahnya)</label>
        <input type="text" id="item_name" name="item_name" value="<?= esc($valItem) ?>" maxlength="150" placeholder="Contoh: Beras 5 kg, Mie 2" autocomplete="off" data-suggest="items" class="<?= $inputClass ?>">
    </div>

    <div data-field="other">
        <label for="description" class="mb-1 block text-sm font-medium">Deskripsi</label>
        <textarea id="description" name="description" rows="2" class="<?= $inputClass ?>"><?= esc($valDesc) ?></textarea>
    </div>

    <div class="flex gap-3 pt-2">
        <a href="<?= site_url('guests/' . $guest->id) ?>" class="flex-1 rounded-lg bg-stone-100 px-4 py-3 text-center text-base font-semibold text-stone-700 hover:bg-stone-200">Batal</a>
        <button type="submit" class="flex-1 rounded-lg bg-emerald-800 px-4 py-3 text-base font-semibold text-white hover:bg-emerald-900">Simpan</button>
    </div>
</form>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/autocomplete.js') ?>" data-url="<?= site_url('guests/suggestions') ?>"></script>
<script>
    (function () {
        var select = document.getElementById('gift_type');
        var blocks = document.querySelectorAll('[data-field]');

        function refresh() {
            blocks.forEach(function (block) {
                var show = block.getAttribute('data-field') === select.value;
                block.classList.toggle('hidden', !show);
                block.querySelectorAll('input, textarea').forEach(function (el) { el.disabled = !show; });
            });
        }

        select.addEventListener('change', refresh);
        refresh();
    })();
</script>
<?= $this->endSection() ?>
