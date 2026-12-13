<?php
$typeLabels = ['money' => 'Uang', 'item' => 'Barang', 'other' => 'Lainnya'];
?>
<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?><?= esc($event->name) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="mb-6">
    <a href="<?= site_url('events') ?>" class="text-sm text-emerald-800 hover:underline">&larr; Semua acara</a>
    <h1 class="mt-2 text-2xl font-bold"><?= esc($event->name) ?></h1>
    <p class="mt-1 text-sm text-stone-500">
        <?= esc($event->event_type) ?> &middot; <?= esc($event->event_date->toLocalizedString('d MMMM yyyy')) ?>
        <?php if (! empty($event->location)): ?> &middot; <?= esc($event->location) ?><?php endif; ?>
        &middot; <?= esc($event->status) ?>
    </p>
    <?php if (! empty($event->description)): ?>
        <p class="mt-3 text-sm text-stone-700"><?= nl2br(esc($event->description)) ?></p>
    <?php endif; ?>
</div>

<div class="mb-6 flex flex-wrap gap-2">
    <a href="<?= site_url('events/' . $event->id . '/guests/new') ?>" class="rounded-lg bg-emerald-800 px-4 py-3 text-sm font-semibold text-white hover:bg-emerald-900">+ Catat tamu</a>
    <a href="<?= site_url('events/' . $event->id . '/guests') ?>" class="rounded-lg bg-white px-4 py-3 text-sm font-semibold text-stone-700 ring-1 ring-stone-200 hover:bg-stone-50">Daftar tamu</a>
    <a href="<?= site_url('events/' . $event->id . '/report') ?>" class="rounded-lg bg-white px-4 py-3 text-sm font-semibold text-stone-700 ring-1 ring-stone-200 hover:bg-stone-50">Laporan</a>
    <a href="<?= site_url('events/' . $event->id . '/edit') ?>" class="rounded-lg bg-white px-4 py-3 text-sm font-semibold text-stone-700 ring-1 ring-stone-200 hover:bg-stone-50">Ubah</a>

    <?php if (! $event->isArchived()): ?>
        <form action="<?= site_url('events/' . $event->id . '/archive') ?>" method="post" data-confirm="Arsipkan acara ini? Data tamu tetap tersimpan.">
            <?= csrf_field() ?>
            <button type="submit" class="rounded-lg bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-700 hover:bg-amber-100">Arsipkan</button>
        </form>
    <?php endif; ?>
</div>

<div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
    <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-stone-200">
        <p class="text-xs text-stone-500">Catatan tamu</p>
        <p class="mt-1 text-2xl font-bold text-emerald-800"><?= esc(number_format($report['total_guest_records'], 0, ',', '.')) ?></p>
    </div>
    <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-stone-200">
        <p class="text-xs text-stone-500">Total pengunjung</p>
        <p class="mt-1 text-2xl font-bold text-emerald-800"><?= esc(number_format($report['total_visitors'], 0, ',', '.')) ?></p>
    </div>
    <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-stone-200">
        <p class="text-xs text-stone-500">Uang diterima</p>
        <p class="mt-1 text-2xl font-bold text-emerald-800">Rp<?= esc(number_format($report['total_money'], 0, ',', '.')) ?></p>
    </div>
    <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-stone-200">
        <p class="text-xs text-stone-500">Barang/lainnya</p>
        <p class="mt-1 text-2xl font-bold text-emerald-800"><?= esc(number_format($report['total_non_money'], 0, ',', '.')) ?></p>
    </div>
</div>

<div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
    <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
        <h2 class="mb-3 font-semibold">Rekap pemberian</h2>
        <ul class="divide-y divide-stone-100 text-sm">
            <?php foreach ($report['summary_by_type'] as $row): ?>
                <li class="flex items-center justify-between py-3">
                    <span><?= esc($typeLabels[$row['gift_type']] ?? $row['gift_type']) ?> (<?= esc((string) $row['total_records']) ?>)</span>
                    <?php if ($row['gift_type'] === 'money'): ?>
                        <span class="font-medium">Rp<?= esc(number_format((float) $row['total_amount'], 0, ',', '.')) ?></span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
            <?php if ($report['summary_by_type'] === []): ?>
                <li class="py-3 text-stone-500">Belum ada pemberian tercatat.</li>
            <?php endif; ?>
        </ul>
    </section>

    <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
        <h2 class="mb-3 font-semibold">Tamu terbaru</h2>
        <ul class="divide-y divide-stone-100 text-sm">
            <?php foreach ($report['latest_guests'] as $guest): ?>
                <li class="py-3">
                    <a href="<?= site_url('guests/' . $guest->id) ?>" class="font-medium hover:text-emerald-800"><?= esc($guest->name) ?></a>
                    
                </li>
            <?php endforeach; ?>
            <?php if ($report['latest_guests'] === []): ?>
                <li class="py-3 text-stone-500">Belum ada tamu tercatat.</li>
            <?php endif; ?>
        </ul>
    </section>
</div>
<?= $this->endSection() ?>
