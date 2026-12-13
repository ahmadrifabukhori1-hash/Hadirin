<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Daftar Tamu<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="mb-6">
    <a href="<?= site_url('events/' . $event->id) ?>" class="text-sm text-emerald-800 hover:underline">&larr; <?= esc($event->name) ?></a>
    <div class="mt-2 flex items-center justify-between gap-3">
        <h1 class="text-2xl font-bold">Daftar Tamu</h1>
        <a href="<?= site_url('events/' . $event->id . '/guests/new') ?>" class="rounded-lg bg-emerald-800 px-4 py-3 text-sm font-semibold text-white hover:bg-emerald-900">+ Catat tamu</a>
    </div>
</div>

<?php
$selectClass = 'w-full rounded-lg border border-stone-300 bg-white px-4 py-3 text-base focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100';
$isFiltered = $keyword !== '' || $village !== '' || $sort !== 'name';
?>
<form method="get" action="<?= site_url('events/' . $event->id . '/guests') ?>" class="mb-4 space-y-2">
    <div class="flex gap-2">
        <input type="search" name="q" value="<?= esc($keyword) ?>" placeholder="Cari nama tamu..."
               class="w-full rounded-lg border border-stone-300 px-4 py-3 text-base focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100">
        <button type="submit" class="rounded-lg bg-emerald-950 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-900">Cari</button>
    </div>
    <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
        <select name="village" aria-label="Filter desa" onchange="this.form.submit()" class="<?= $selectClass ?>">
            <option value="">Semua desa</option>
            <option value="__none" <?= $village === '__none' ? 'selected' : '' ?>>Tanpa desa</option>
            <?php foreach ($villages as $v): ?>
                <option value="<?= esc($v, 'attr') ?>" <?= $village === $v ? 'selected' : '' ?>><?= esc($v) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="sort" aria-label="Urutkan" onchange="this.form.submit()" class="<?= $selectClass ?>">
            <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Urut nama (A-Z)</option>
            <option value="village" <?= $sort === 'village' ? 'selected' : '' ?>>Urut desa (A-Z)</option>
            <option value="latest" <?= $sort === 'latest' ? 'selected' : '' ?>>Terbaru datang</option>
        </select>
    </div>
    <?php if ($isFiltered): ?>
        <a href="<?= site_url('events/' . $event->id . '/guests') ?>" class="inline-block text-sm text-emerald-800 hover:underline">Reset filter</a>
    <?php endif; ?>
</form>

<div class="overflow-x-auto rounded-2xl bg-white shadow-sm ring-1 ring-stone-200">
    <table class="min-w-full text-left text-sm">
        <thead class="bg-stone-50 text-xs uppercase tracking-wide text-stone-500">
            <tr>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Desa</th>
                <th class="px-4 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            <?php foreach ($guests as $guest): ?>
                <tr>
                    <td class="px-4 py-3 font-medium"><a href="<?= site_url('guests/' . $guest->id) ?>" data-guest-open class="hover:text-emerald-800"><?= esc($guest->name) ?></a></td>
                    <td class="px-4 py-3 text-stone-600"><?= esc($guest->village ?: '-') ?></td>
                    <td class="px-4 py-3">
                        <div class="flex gap-2">
                            <a href="<?= site_url('guests/' . $guest->id) ?>" data-guest-open class="rounded-lg bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-900 hover:bg-emerald-100">Buka</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if ($guests === []): ?>
                <tr><td colspan="3" class="px-4 py-6 text-center text-stone-500"><?= $keyword !== '' ? 'Tidak ada tamu dengan nama tersebut.' : 'Belum ada tamu tercatat.' ?></td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
$pager->setPath(site_url('events/' . $event->id . '/guests'), 'guests');
$total = $pager->getTotal('guests');
?>
<p class="mt-3 text-center text-xs text-stone-500">
    Menampilkan <?= count($guests) ?> dari <?= esc(number_format($total, 0, ',', '.')) ?> tamu
    &middot; Halaman <?= (int) $pager->getCurrentPage('guests') ?> dari <?= (int) max(1, $pager->getPageCount('guests')) ?>
</p>
<?php if ($pager->getPageCount('guests') > 1): ?>
    <?= $pager->only(['q', 'sort', 'village'])->links('guests', 'tailwind_full') ?>
<?php endif; ?>

<!-- Jendela melayang detail tamu -->
<div id="guest-modal" class="fixed inset-0 z-[55] hidden items-end justify-center bg-stone-900/50 sm:items-center sm:px-4">
    <div class="max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-t-2xl bg-white p-5 shadow-xl sm:rounded-2xl">
        <div id="guest-modal-body"></div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    'use strict';

    var modal = document.getElementById('guest-modal');
    var body = document.getElementById('guest-modal-body');
    var modalBase = <?= json_encode(site_url('guests')) ?>;
    if (!modal || !body) return;

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        body.innerHTML = '';
    }

    function openModal(guestId, fallbackUrl) {
        body.innerHTML = '<p class="py-8 text-center text-sm text-stone-500">Memuat...</p>';
        modal.classList.remove('hidden');
        modal.classList.add('flex');

        fetch(modalBase + '/' + guestId + '/modal', {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin'
        }).then(function (response) {
            if (!response.ok) throw new Error('gagal');
            return response.text();
        }).then(function (html) {
            body.innerHTML = html;
        }).catch(function () {
            window.location.href = fallbackUrl;
        });
    }

    document.addEventListener('click', function (event) {
        var link = event.target.closest('a[data-guest-open]');

        if (link) {
            // Biarkan Ctrl/Cmd+klik membuka tab baru seperti biasa.
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.button !== 0) return;
            var match = link.getAttribute('href').match(/\/guests\/(\d+)/);
            if (!match) return;
            event.preventDefault();
            openModal(match[1], link.href);
            return;
        }

        if (event.target.closest('[data-guest-close]') || event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeModal();
    });
})();
</script>
<?= $this->endSection() ?>
