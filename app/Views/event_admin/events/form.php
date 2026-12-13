<?php
$types = ['Pernikahan', 'Khitanan', 'Syukuran', 'Reuni', 'Pengajian', 'Lainnya'];
$statuses = ['draft' => 'Draft', 'active' => 'Aktif', 'completed' => 'Selesai', 'archived' => 'Diarsipkan'];

$valName   = old('name', $event?->name ?? '');
$valType   = old('event_type', $event?->event_type ?? '');
$valDate   = old('event_date', $event ? $event->event_date->toDateString() : '');
$valLoc    = old('location', $event?->location ?? '');
$valDesc   = old('description', $event?->description ?? '');
$valStatus = old('status', $event?->status ?? 'draft');

$inputClass = 'w-full rounded-lg border border-stone-300 px-4 py-3 text-base focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100';
?>
<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?><?= esc($title) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1 class="mb-6 text-2xl font-bold"><?= esc($title) ?></h1>

<form action="<?= $action ?>" method="post" class="max-w-2xl space-y-4 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200 sm:p-6">
    <?= csrf_field() ?>

    <div>
        <label for="name" class="mb-1 block text-sm font-medium">Nama acara</label>
        <input type="text" id="name" name="name" value="<?= esc($valName) ?>" required maxlength="150" class="<?= $inputClass ?>">
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label for="event_type" class="mb-1 block text-sm font-medium">Jenis acara</label>
            <input type="text" id="event_type" name="event_type" value="<?= esc($valType) ?>" list="event-types" required maxlength="60" class="<?= $inputClass ?>">
            <datalist id="event-types">
                <?php foreach ($types as $type): ?>
                    <option value="<?= esc($type) ?>"></option>
                <?php endforeach; ?>
            </datalist>
        </div>
        <div>
            <label for="event_date" class="mb-1 block text-sm font-medium">Tanggal</label>
            <input type="date" id="event_date" name="event_date" value="<?= esc($valDate) ?>" required class="<?= $inputClass ?>">
        </div>
    </div>

    <div>
        <label for="location" class="mb-1 block text-sm font-medium">Lokasi</label>
        <input type="text" id="location" name="location" value="<?= esc($valLoc) ?>" maxlength="255" class="<?= $inputClass ?>">
    </div>

    <div>
        <label for="description" class="mb-1 block text-sm font-medium">Deskripsi</label>
        <textarea id="description" name="description" rows="3" class="<?= $inputClass ?>"><?= esc($valDesc) ?></textarea>
    </div>

    <div>
        <label for="status" class="mb-1 block text-sm font-medium">Status</label>
        <select id="status" name="status" class="<?= $inputClass ?>">
            <?php foreach ($statuses as $value => $label): ?>
                <option value="<?= esc($value) ?>" <?= $valStatus === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="flex gap-3 pt-2">
        <a href="<?= site_url('events') ?>" class="flex-1 rounded-lg bg-stone-100 px-4 py-3 text-center text-base font-semibold text-stone-700 hover:bg-stone-200">Batal</a>
        <button type="submit" class="flex-1 rounded-lg bg-emerald-800 px-4 py-3 text-base font-semibold text-white hover:bg-emerald-900">Simpan</button>
    </div>
</form>
<?= $this->endSection() ?>
