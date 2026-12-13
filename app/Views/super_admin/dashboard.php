<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Dashboard Super Admin<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1 class="mb-6 text-2xl font-bold">Dashboard Super Admin</h1>

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
        <p class="text-sm text-stone-500">Total pengguna</p>
        <p class="mt-1 text-3xl font-bold text-emerald-800"><?= esc(number_format($overview['total_users'], 0, ',', '.')) ?></p>
    </div>
    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
        <p class="text-sm text-stone-500">Total acara</p>
        <p class="mt-1 text-3xl font-bold text-emerald-800"><?= esc(number_format($overview['total_events'], 0, ',', '.')) ?></p>
    </div>
</div>

<div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
    <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="font-semibold">Pengguna terbaru</h2>
            <a href="<?= site_url('admin/users') ?>" class="text-sm font-medium text-emerald-800 hover:underline">Kelola</a>
        </div>
        <ul class="divide-y divide-stone-100">
            <?php foreach ($overview['latest_users'] as $user): ?>
                <li class="py-3">
                    <p class="text-sm font-medium"><?= esc($user->name) ?></p>
                    <p class="text-xs text-stone-500"><?= esc($user->email) ?> &middot; <?= esc($user->role) ?></p>
                </li>
            <?php endforeach; ?>
            <?php if ($overview['latest_users'] === []): ?>
                <li class="py-3 text-sm text-stone-500">Belum ada pengguna.</li>
            <?php endif; ?>
        </ul>
    </section>

    <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="font-semibold">Acara terbaru</h2>
            <a href="<?= site_url('admin/events') ?>" class="text-sm font-medium text-emerald-800 hover:underline">Lihat semua</a>
        </div>
        <ul class="divide-y divide-stone-100">
            <?php foreach ($overview['latest_events'] as $event): ?>
                <li class="py-3">
                    <p class="text-sm font-medium"><?= esc($event->name) ?></p>
                    <p class="text-xs text-stone-500"><?= esc($event->event_type) ?> &middot; <?= esc($event->status) ?></p>
                </li>
            <?php endforeach; ?>
            <?php if ($overview['latest_events'] === []): ?>
                <li class="py-3 text-sm text-stone-500">Belum ada acara.</li>
            <?php endif; ?>
        </ul>
    </section>
</div>
<?= $this->endSection() ?>
