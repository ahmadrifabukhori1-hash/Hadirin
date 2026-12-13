<?php
$typeLabels = ['money' => 'Uang', 'item' => 'Barang', 'other' => 'Lainnya'];
?>
<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?><?= esc($guest->name) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<a href="<?= site_url('events/' . $event->id . '/guests') ?>" class="text-sm text-emerald-800 hover:underline">&larr; Daftar tamu <?= esc($event->name) ?></a>

<div class="mb-6 mt-2 flex flex-wrap items-start justify-between gap-3">
    <div>
        <h1 class="text-2xl font-bold"><?= esc($guest->name) ?></h1>
        <p class="mt-1 text-sm text-stone-500">
            Datang <?= esc($guest->attended_at->toLocalizedString('d MMM yyyy HH:mm')) ?>
        </p>
        <?php if (! empty($guest->village)): ?>
            <p class="mt-1 text-sm text-stone-500">Desa asal: <?= esc($guest->village) ?></p>
        <?php endif; ?>
        <?php if (! empty($guest->notes)): ?>
            <p class="mt-2 text-sm text-stone-700"><?= nl2br(esc($guest->notes)) ?></p>
        <?php endif; ?>
    </div>
    <div class="flex gap-2">
        <a href="<?= site_url('guests/' . $guest->id . '/edit') ?>" class="rounded-lg bg-white px-4 py-3 text-sm font-semibold text-stone-700 ring-1 ring-stone-200 hover:bg-stone-50">Ubah</a>
    </div>
</div>

<section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
    <div class="mb-3 flex items-center justify-between">
        <h2 class="font-semibold">Pemberian</h2>
        <a href="<?= site_url('guests/' . $guest->id . '/gifts/new') ?>" class="rounded-lg bg-emerald-800 px-4 py-2.5 text-xs font-semibold text-white hover:bg-emerald-900">+ Tambah</a>
    </div>

    <ul class="divide-y divide-stone-100">
        <?php foreach ($gifts as $gift): ?>
            <li class="flex flex-wrap items-center justify-between gap-2 py-3">
                <div>
                    <p class="text-sm font-medium"><?= esc($gift->label()) ?></p>
                    <p class="text-xs text-stone-500"><?= esc($typeLabels[$gift->gift_type] ?? $gift->gift_type) ?></p>
                </div>
                <div class="flex gap-2">
                    <a href="<?= site_url('gifts/' . $gift->id . '/edit') ?>" class="rounded-lg bg-stone-100 px-3 py-2 text-xs font-semibold text-stone-700 hover:bg-stone-200">Ubah</a>
                    <form action="<?= site_url('gifts/' . $gift->id . '/delete') ?>" method="post" data-confirm="Hapus pemberian ini?">
                        <?= csrf_field() ?>
                        <button type="submit" class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-100">Hapus</button>
                    </form>
                </div>
            </li>
        <?php endforeach; ?>
        <?php if ($gifts === []): ?>
            <li class="py-3 text-sm text-stone-500">Tamu ini tidak membawa pemberian.</li>
        <?php endif; ?>
    </ul>
</section>
<?= $this->endSection() ?>
