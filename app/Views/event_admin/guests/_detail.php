<?php
$typeLabels = ['money' => 'Uang', 'item' => 'Barang', 'other' => 'Lainnya'];
?>
<div class="flex items-start justify-between gap-3">
    <div class="min-w-0">
        <h2 class="break-words text-xl font-bold"><?= esc($guest->name) ?></h2>
        <p class="mt-1 text-sm text-stone-500">Desa asal: <?= esc($guest->village ?: '-') ?></p>
        <p class="mt-1 text-sm text-stone-500">Datang <?= esc($guest->attended_at->toLocalizedString('d MMM yyyy HH:mm')) ?></p>
    </div>
    <button type="button" data-guest-close aria-label="Tutup" class="shrink-0 rounded-lg p-2 text-stone-500 hover:bg-stone-100">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
    </button>
</div>

<?php if (! empty($guest->notes)): ?>
    <p class="mt-3 rounded-lg bg-stone-50 px-3 py-2 text-sm text-stone-700"><?= nl2br(esc($guest->notes)) ?></p>
<?php endif; ?>

<div class="mt-5 flex items-center justify-between">
    <h3 class="font-semibold">Pemberian</h3>
    <a href="<?= site_url('guests/' . $guest->id . '/gifts/new') ?>" class="rounded-lg bg-emerald-800 px-4 py-2.5 text-xs font-semibold text-white hover:bg-emerald-900">+ Tambah</a>
</div>

<ul class="mt-2 divide-y divide-stone-100">
    <?php foreach ($gifts as $gift): ?>
        <li class="flex flex-wrap items-center justify-between gap-2 py-3">
            <div>
                <p class="text-sm font-medium"><?= esc($gift->label()) ?></p>
                <p class="text-xs text-stone-500"><?= esc($typeLabels[$gift->gift_type] ?? $gift->gift_type) ?></p>
            </div>
            <a href="<?= site_url('gifts/' . $gift->id . '/edit') ?>" class="rounded-lg bg-stone-100 px-3 py-2 text-xs font-semibold text-stone-700 hover:bg-stone-200">Ubah</a>
        </li>
    <?php endforeach; ?>
    <?php if ($gifts === []): ?>
        <li class="py-3 text-sm text-stone-500">Tamu ini tidak membawa pemberian.</li>
    <?php endif; ?>
</ul>

<div class="mt-5 flex gap-2">
    <a href="<?= site_url('guests/' . $guest->id . '/edit') ?>" class="flex-1 rounded-lg bg-white px-4 py-3 text-center text-sm font-semibold text-stone-700 ring-1 ring-stone-200 hover:bg-stone-50">Ubah tamu</a>
    <button type="button" data-guest-close class="flex-1 rounded-lg bg-stone-100 px-4 py-3 text-sm font-semibold text-stone-700 hover:bg-stone-200">Tutup</button>
</div>
