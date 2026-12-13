<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Semua Acara<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1 class="mb-6 text-2xl font-bold">Semua Acara</h1>

<div class="overflow-x-auto rounded-2xl bg-white shadow-sm ring-1 ring-stone-200">
    <table class="min-w-full text-left text-sm">
        <thead class="bg-stone-50 text-xs uppercase tracking-wide text-stone-500">
            <tr>
                <th class="px-4 py-3">Acara</th>
                <th class="px-4 py-3">Jenis</th>
                <th class="px-4 py-3">Tanggal</th>
                <th class="px-4 py-3">Pemilik</th>
                <th class="px-4 py-3">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            <?php foreach ($events as $event): ?>
                <tr>
                    <td class="px-4 py-3 font-medium"><?= esc($event->name) ?></td>
                    <td class="px-4 py-3"><?= esc($event->event_type) ?></td>
                    <td class="px-4 py-3"><?= esc($event->event_date->toLocalizedString('d MMM yyyy')) ?></td>
                    <td class="px-4 py-3"><?= esc($event->owner_name) ?></td>
                    <td class="px-4 py-3"><?= esc($event->status) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if ($events === []): ?>
                <tr><td colspan="5" class="px-4 py-6 text-center text-stone-500">Belum ada acara.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
