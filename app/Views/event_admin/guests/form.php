<?php
$valName  = old('name', $guest?->name ?? '');
$valVillage = old('village', $guest?->village ?? '');
$valNotes = old('notes', $guest?->notes ?? '');
$oldGifts = old('gifts');
$oldGifts = is_array($oldGifts) ? array_values($oldGifts) : [];
$inputClass = 'w-full rounded-lg border border-stone-300 px-4 py-3 text-base focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100';
?>
<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?><?= esc($title) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<a href="<?= site_url('events/' . $event->id . '/guests') ?>" class="text-sm text-emerald-800 hover:underline">&larr; <?= esc($event->name) ?></a>
<h1 class="mb-6 mt-2 text-2xl font-bold"><?= esc($title) ?></h1>

<form action="<?= $action ?>" method="post" class="max-w-2xl space-y-4 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200 sm:p-6">
    <?= csrf_field() ?>

    <?php if (session()->getFlashdata('duplicate')): ?>
        <label class="flex items-start gap-3 rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-800 ring-1 ring-amber-200">
            <input type="checkbox" name="confirm_duplicate" value="1" class="mt-1 h-5 w-5">
            <span>Nama dan desa ini sudah tercatat di acara ini. Centang jika memang orang berbeda, lalu simpan lagi.</span>
        </label>
    <?php endif; ?>

    <div>
        <label for="name" class="mb-1 block text-sm font-medium">Nama tamu</label>
        <input type="text" id="name" name="name" value="<?= esc($valName) ?>" required maxlength="150" autofocus class="<?= $inputClass ?>">
    </div>

    <div>
        <label for="village" class="mb-1 block text-sm font-medium">Desa asal</label>
        <input type="text" id="village" name="village" value="<?= esc($valVillage) ?>" maxlength="100" placeholder="Contoh: Desa Sukamaju" autocomplete="off" data-suggest="villages" class="<?= $inputClass ?>">
    </div>

    <div>
        <label for="notes" class="mb-1 block text-sm font-medium">Catatan</label>
        <textarea id="notes" name="notes" rows="2" class="<?= $inputClass ?>"><?= esc($valNotes) ?></textarea>
    </div>

    <?php if ($guest === null): ?>
        <div class="border-t border-stone-200 pt-4">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="font-semibold">Pemberian</h2>
                <button type="button" id="add-gift" class="rounded-lg bg-amber-100 px-3 py-2 text-xs font-semibold text-amber-900 hover:bg-amber-200">+ Tambah pemberian</button>
            </div>
            <p class="mb-3 text-xs text-stone-500">Tambahkan minimal satu pemberian. Catat hanya nama orang yang memberikan.</p>
            <div id="gift-rows" class="space-y-3" data-old="<?= esc(json_encode($oldGifts), 'attr') ?>"></div>
        </div>
    <?php endif; ?>

    <div class="flex gap-3 pt-2">
        <a href="<?= site_url('events/' . $event->id . '/guests') ?>" class="flex-1 rounded-lg bg-stone-100 px-4 py-3 text-center text-base font-semibold text-stone-700 hover:bg-stone-200">Batal</a>
        <button type="submit" class="flex-1 rounded-lg bg-emerald-800 px-4 py-3 text-base font-semibold text-white hover:bg-emerald-900">Simpan</button>
    </div>
</form>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/autocomplete.js') ?>" data-url="<?= site_url('guests/suggestions') ?>"></script>
<?php if ($guest === null): ?>
<script src="<?= base_url('assets/js/gift-rows.js') ?>"></script>
<?php endif; ?>
<?= $this->endSection() ?>
