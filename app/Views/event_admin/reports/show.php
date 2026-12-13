<?php
$event = $report['event'];
$typeLabels = ['money' => 'Uang', 'item' => 'Barang', 'other' => 'Lainnya'];
?>
<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Laporan <?= esc($event->name) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<a href="<?= site_url('events/' . $event->id) ?>" class="text-sm text-emerald-800 hover:underline">&larr; <?= esc($event->name) ?></a>

<div class="mb-6 mt-2 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-bold">Laporan</h1>
    <div class="flex gap-2">
        <a href="<?= site_url('events/' . $event->id . '/report/pdf') ?>" class="rounded-lg bg-red-600 px-4 py-3 text-sm font-semibold text-white hover:bg-red-700">Unduh PDF</a>
        <a href="<?= site_url('events/' . $event->id . '/report/excel') ?>" class="rounded-lg bg-green-600 px-4 py-3 text-sm font-semibold text-white hover:bg-green-700">Unduh Excel</a>
    </div>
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
        <h2 class="mb-3 font-semibold">Rekapitulasi pemberian</h2>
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
        <h2 class="mb-3 font-semibold">Barang yang diterima</h2>
        <ul class="divide-y divide-stone-100 text-sm">
            <?php foreach ($report['items'] as $item): ?>
                <li class="py-3">
                    <span class="font-medium"><?= esc($item->label()) ?></span>
                    <span class="text-xs text-stone-500">dari <?= esc($item->guest_name) ?></span>
                </li>
            <?php endforeach; ?>
            <?php if ($report['items'] === []): ?>
                <li class="py-3 text-stone-500">Belum ada barang tercatat.</li>
            <?php endif; ?>
        </ul>
    </section>
</div>

<section class="mt-6 rounded-2xl bg-white shadow-sm ring-1 ring-stone-200">
    <h2 class="px-5 pt-5 font-semibold">Daftar seluruh tamu</h2>
    <div class="mt-3 overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-stone-50 text-xs uppercase tracking-wide text-stone-500">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Desa</th>
                    <th class="px-4 py-3">Datang</th>
                    <th class="px-4 py-3">Catatan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                <?php foreach ($report['guests'] as $guest): ?>
                    <tr>
                        <td class="px-4 py-3 font-medium"><?= esc($guest->name) ?></td>
                        <td class="px-4 py-3 text-stone-600"><?= esc($guest->village ?: '-') ?></td>
                        <td class="whitespace-nowrap px-4 py-3 text-stone-500"><?= esc($guest->attended_at->toLocalizedString('d MMM HH:mm')) ?></td>
                        <td class="px-4 py-3 text-stone-500"><?= esc((string) ($guest->notes ?? '')) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($report['guests'] === []): ?>
                    <tr><td colspan="4" class="px-4 py-6 text-center text-stone-500">Belum ada tamu tercatat.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>
