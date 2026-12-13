<?php
$role = (string) session()->get('user_role');
$userName = (string) session()->get('user_name');
$path = trim(uri_string(), '/');

if ($role === 'super_admin') {
    $nav = [
        ['label' => 'Dashboard', 'url' => 'admin', 'match' => 'admin', 'exact' => true],
        ['label' => 'Pengguna', 'url' => 'admin/users', 'match' => 'admin/users', 'exact' => false],
        ['label' => 'Semua Acara', 'url' => 'admin/events', 'match' => 'admin/events', 'exact' => false],
    ];
} else {
    $nav = [
        ['label' => 'Dashboard', 'url' => 'panel', 'match' => 'panel', 'exact' => true],
        ['label' => 'Acara Saya', 'url' => 'events', 'match' => 'events', 'exact' => false],
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->renderSection('title') ?> - Hadirin</title>
    <link rel="icon" type="image/png" href="<?= base_url('assets/img/logo-128.png') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body class="bg-stone-50 text-stone-800 antialiased">

<!-- Bar atas (mobile) -->
<header class="sticky top-3 z-30 mx-3 mt-3 flex items-center justify-between rounded-2xl bg-white px-4 py-3 lg:hidden">
    <a href="<?= site_url($nav[0]['url']) ?>" class="flex items-center gap-2 text-lg font-bold text-emerald-800">
        <img src="<?= base_url('assets/img/logo-128.png') ?>" alt="" class="h-9 w-9">
        Hadirin
    </a>
    <button type="button" id="menu-toggle" aria-label="Buka menu"
            class="rounded-lg p-2 text-stone-600 hover:bg-stone-100">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>
</header>

<div id="sidebar-overlay" class="fixed inset-0 z-40 hidden bg-stone-900/50 lg:hidden"></div>

<!-- Sidebar -->
<aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col bg-white transition-transform duration-200 lg:inset-y-3 lg:left-3 lg:translate-x-0 lg:rounded-2xl">
    <div class="px-6 py-5">
        <a href="<?= site_url($nav[0]['url']) ?>" class="flex items-center gap-3 text-2xl font-bold tracking-tight text-emerald-800">
            <img src="<?= base_url('assets/img/logo-128.png') ?>" alt="" class="h-11 w-11">
            Hadirin
        </a>
        <p class="text-xs text-stone-500"><?= $role === 'super_admin' ? 'Super Admin' : 'Admin Acara' ?></p>
    </div>

    <nav class="flex-1 space-y-1 px-3">
        <?php foreach ($nav as $item): ?>
            <?php
            $active = $item['exact']
                ? ($path === $item['match'])
                : ($path === $item['match'] || str_starts_with($path, $item['match'] . '/'));
            ?>
            <a href="<?= site_url($item['url']) ?>"
               class="block rounded-lg px-4 py-3 text-sm font-medium <?= $active ? 'bg-emerald-50 text-emerald-900' : 'text-stone-600 hover:bg-stone-100' ?>">
                <?= esc($item['label']) ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="border-t border-stone-200 p-4">
        <p class="truncate text-sm font-medium"><?= esc($userName) ?></p>
        <form action="<?= site_url('logout') ?>" method="post" class="mt-2">
            <?= csrf_field() ?>
            <button type="submit" class="w-full rounded-lg bg-emerald-950 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-900">Keluar</button>
        </form>
    </div>
</aside>

<!-- Konten -->
<main class="px-4 py-6 lg:ml-72 lg:px-8 lg:py-8">
    <div class="mx-auto max-w-5xl">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="mb-4 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800 ring-1 ring-green-200"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800 ring-1 ring-red-200"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <?php $flashErrors = session()->getFlashdata('errors'); ?>
        <?php if (! empty($flashErrors) && is_array($flashErrors)): ?>
            <div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800 ring-1 ring-red-200">
                <ul class="list-disc space-y-1 pl-5">
                    <?php foreach ($flashErrors as $message): ?>
                        <li><?= esc($message) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </div>
</main>

<!-- Modal konfirmasi (dipakai form dengan atribut data-confirm) -->
<div id="confirm-modal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-stone-900/50 px-4">
    <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl">
        <h2 class="text-lg font-semibold">Konfirmasi</h2>
        <p id="confirm-message" class="mt-2 text-sm text-stone-600"></p>
        <div class="mt-6 flex gap-3">
            <button type="button" id="confirm-cancel" class="flex-1 rounded-lg bg-stone-100 px-4 py-3 text-sm font-semibold text-stone-700 hover:bg-stone-200">Batal</button>
            <button type="button" id="confirm-ok" class="flex-1 rounded-lg bg-red-600 px-4 py-3 text-sm font-semibold text-white hover:bg-red-700">Ya, lanjutkan</button>
        </div>
    </div>
</div>

<script src="<?= base_url('assets/js/app.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
