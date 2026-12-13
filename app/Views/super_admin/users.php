<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Pengguna<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1 class="mb-6 text-2xl font-bold">Pengguna</h1>

<div class="overflow-x-auto rounded-2xl bg-white shadow-sm ring-1 ring-stone-200">
    <table class="min-w-full text-left text-sm">
        <thead class="bg-stone-50 text-xs uppercase tracking-wide text-stone-500">
            <tr>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Role</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            <?php foreach ($users as $user): ?>
                <tr>
                    <td class="px-4 py-3 font-medium"><?= esc($user->name) ?></td>
                    <td class="px-4 py-3"><?= esc($user->email) ?></td>
                    <td class="px-4 py-3"><?= esc($user->role) ?></td>
                    <td class="px-4 py-3">
                        <?php if ($user->isActive()): ?>
                            <span class="rounded-full bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700">Aktif</span>
                        <?php else: ?>
                            <span class="rounded-full bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700">Nonaktif</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-3">
                        <?php if ($user->isEventAdmin()): ?>
                            <form action="<?= site_url('admin/users/' . $user->id . '/toggle') ?>" method="post"
                                  data-confirm="<?= $user->isActive() ? 'Nonaktifkan akun ini? Pengguna tidak bisa login lagi.' : 'Aktifkan kembali akun ini?' ?>">
                                <?= csrf_field() ?>
                                <button type="submit" class="rounded-lg px-3 py-2 text-xs font-semibold <?= $user->isActive() ? 'bg-red-50 text-red-700 hover:bg-red-100' : 'bg-green-50 text-green-700 hover:bg-green-100' ?>">
                                    <?= $user->isActive() ? 'Nonaktifkan' : 'Aktifkan' ?>
                                </button>
                            </form>
                        <?php else: ?>
                            <span class="text-xs text-stone-400">-</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
