<?php
$totals = $data['totals'];
$labels = [];
$values = [];

foreach ($data['arrivals'] as $row) {
    $labels[] = date('d/m', strtotime((string) $row['day']));
    $values[] = (int) $row['visitors'];
}
?>
<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="mb-6 flex items-center justify-between gap-3">
    <h1 class="text-2xl font-bold">Dashboard</h1>
    <a href="<?= site_url('events') ?>" class="rounded-lg bg-emerald-800 px-4 py-3 text-sm font-semibold text-white hover:bg-emerald-900">Acara Saya</a>
</div>

<div class="grid grid-cols-2 gap-4 lg:grid-cols-5">
    <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-stone-200">
        <p class="text-xs text-stone-500">Total acara</p>
        <p class="mt-1 text-2xl font-bold text-emerald-800"><?= esc(number_format($totals['total_events'], 0, ',', '.')) ?></p>
    </div>
    <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-stone-200">
        <p class="text-xs text-stone-500">Catatan tamu</p>
        <p class="mt-1 text-2xl font-bold text-emerald-800"><?= esc(number_format($totals['total_guest_records'], 0, ',', '.')) ?></p>
    </div>
    <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-stone-200">
        <p class="text-xs text-stone-500">Total pengunjung</p>
        <p class="mt-1 text-2xl font-bold text-emerald-800"><?= esc(number_format($totals['total_visitors'], 0, ',', '.')) ?></p>
    </div>
    <div class="col-span-2 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-stone-200 lg:col-span-1">
        <p class="text-xs text-stone-500">Uang diterima</p>
        <p class="mt-1 text-2xl font-bold text-emerald-800">Rp<?= esc(number_format($totals['total_money'], 0, ',', '.')) ?></p>
    </div>
    <div class="col-span-2 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-stone-200 lg:col-span-1">
        <p class="text-xs text-stone-500">Barang/hadiah</p>
        <p class="mt-1 text-2xl font-bold text-emerald-800"><?= esc(number_format($totals['total_items'], 0, ',', '.')) ?></p>
    </div>
</div>

<div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
    <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
        <h2 class="mb-3 font-semibold">Kedatangan per hari</h2>
        <?php if ($labels === []): ?>
            <p class="py-6 text-center text-sm text-stone-500">Belum ada data kedatangan.</p>
        <?php else: ?>
            <div class="relative h-64">
                <canvas id="arrival-chart"
                        data-labels="<?= esc(json_encode($labels), 'attr') ?>"
                        data-values="<?= esc(json_encode($values), 'attr') ?>"></canvas>
            </div>
        <?php endif; ?>
    </section>

    <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="font-semibold">Tamu terbaru</h2>
            <a href="<?= site_url('events') ?>" class="text-sm font-medium text-emerald-800 hover:underline">Acara saya</a>
        </div>
        <ul class="divide-y divide-stone-100">
            <?php foreach ($data['latest_guests'] as $guest): ?>
                <li class="py-3">
                    <p class="text-sm font-medium"><?= esc($guest->name) ?></p>
                    <p class="text-xs text-stone-500"><?= esc($guest->event_name) ?> &middot; <?= esc($guest->attended_at->toLocalizedString('d MMM yyyy HH:mm')) ?></p>
                </li>
            <?php endforeach; ?>
            <?php if ($data['latest_guests'] === []): ?>
                <li class="py-3 text-sm text-stone-500">Belum ada tamu tercatat.</li>
            <?php endif; ?>
        </ul>
    </section>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if ($labels !== []): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    (function () {
        var canvas = document.getElementById('arrival-chart');
        if (!canvas || typeof Chart === 'undefined') return;

        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: JSON.parse(canvas.dataset.labels),
                datasets: [{
                    label: 'Pengunjung',
                    data: JSON.parse(canvas.dataset.values),
                    backgroundColor: '#166534',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });
    })();
</script>
<?php endif; ?>
<?= $this->endSection() ?>
