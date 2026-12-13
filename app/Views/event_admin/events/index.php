<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Acara Saya<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="mb-6 flex items-center justify-between gap-3">
    <h1 class="text-2xl font-bold">Acara Saya</h1>
    <a href="<?= site_url('events/new') ?>" class="rounded-lg bg-emerald-800 px-4 py-3 text-sm font-semibold text-white hover:bg-emerald-900">+ Tambah acara</a>
</div>

<?php if ($events === []): ?>
    <div class="rounded-2xl bg-white p-8 text-center shadow-sm ring-1 ring-stone-200">
        <p class="text-stone-500">Belum ada acara. Buat acara pertama Anda untuk mulai mencatat tamu.</p>
    </div>
<?php else: ?>
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <?php foreach ($events as $event): ?>
            <?php
            $badge = [
                'draft'     => 'bg-stone-100 text-stone-700',
                'active'    => 'bg-green-50 text-green-700',
                'completed' => 'bg-emerald-50 text-emerald-800',
                'archived'  => 'bg-amber-50 text-amber-700',
            ][$event->status] ?? 'bg-stone-100 text-stone-700';
            ?>
            <article class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
                <div class="flex items-start justify-between gap-2">
                    <h2 class="font-semibold"><a href="<?= site_url('events/' . $event->id) ?>" class="hover:text-emerald-800"><?= esc($event->name) ?></a></h2>
                    <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-medium <?= $badge ?>"><?= esc($event->status) ?></span>
                </div>
                <p class="mt-1 text-sm text-stone-500"><?= esc($event->event_type) ?> &middot; <?= esc($event->event_date->toLocalizedString('d MMM yyyy')) ?></p>
                <?php if (! empty($event->location)): ?>
                    <p class="mt-1 text-sm text-stone-500"><?= esc($event->location) ?></p>
                <?php endif; ?>

                <div class="mt-4 flex flex-wrap gap-2">
                    <a href="<?= site_url('events/' . $event->id) ?>" class="rounded-lg bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-900 hover:bg-emerald-100">Buka</a>
                    <a href="<?= site_url('events/' . $event->id . '/edit') ?>" class="rounded-lg bg-stone-100 px-3 py-2 text-xs font-semibold text-stone-700 hover:bg-stone-200">Ubah</a>

                    <?php if (! $event->isArchived()): ?>
                        <form action="<?= site_url('events/' . $event->id . '/archive') ?>" method="post" data-confirm="Arsipkan acara ini? Data tamu tetap tersimpan.">
                            <?= csrf_field() ?>
                            <button type="submit" class="rounded-lg bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-700 hover:bg-amber-100">Arsipkan</button>
                        </form>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
