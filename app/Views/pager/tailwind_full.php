<?php

/**
 * Template paginasi bergaya Tailwind.
 *
 * @var \CodeIgniter\Pager\PagerRenderer $pager
 */
$pager->setSurroundCount(1);

$base = 'inline-flex min-w-[2.5rem] items-center justify-center rounded-lg px-3 py-2 text-sm font-medium';
?>
<nav aria-label="Navigasi halaman" class="mt-4 flex flex-wrap items-center justify-center gap-1.5">
    <?php if ($pager->hasPreviousPage()): ?>
        <a href="<?= $pager->getFirst() ?>" class="<?= $base ?> bg-white text-stone-700 ring-1 ring-stone-200 hover:bg-stone-50" aria-label="Halaman pertama">&laquo;</a>
        <a href="<?= $pager->getPreviousPage() ?>" class="<?= $base ?> bg-white text-stone-700 ring-1 ring-stone-200 hover:bg-stone-50" aria-label="Sebelumnya">&lsaquo;</a>
    <?php endif; ?>

    <?php foreach ($pager->links() as $link): ?>
        <a href="<?= $link['uri'] ?>"
           class="<?= $base ?> <?= $link['active'] ? 'bg-emerald-800 text-white' : 'bg-white text-stone-700 ring-1 ring-stone-200 hover:bg-stone-50' ?>"
           <?= $link['active'] ? 'aria-current="page"' : '' ?>>
            <?= $link['title'] ?>
        </a>
    <?php endforeach; ?>

    <?php if ($pager->hasNextPage()): ?>
        <a href="<?= $pager->getNextPage() ?>" class="<?= $base ?> bg-white text-stone-700 ring-1 ring-stone-200 hover:bg-stone-50" aria-label="Berikutnya">&rsaquo;</a>
        <a href="<?= $pager->getLast() ?>" class="<?= $base ?> bg-white text-stone-700 ring-1 ring-stone-200 hover:bg-stone-50" aria-label="Halaman terakhir">&raquo;</a>
    <?php endif; ?>
</nav>
