<?= $this->extend('layouts/auth') ?>

<?= $this->section('title') ?>Daftar<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h2 class="mb-6 text-xl font-semibold">Buat akun baru</h2>

<form action="<?= site_url('register') ?>" method="post" class="space-y-4" id="register-form">
    <?= csrf_field() ?>

    <div>
        <label for="name" class="mb-1 block text-sm font-medium">Nama lengkap</label>
        <input type="text" id="name" name="name" value="<?= esc(old('name')) ?>"
               required minlength="3" maxlength="100" autocomplete="name"
               class="w-full rounded-lg border border-stone-300 px-4 py-3 text-base focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100">
    </div>

    <div>
        <label for="email" class="mb-1 block text-sm font-medium">Email</label>
        <input type="email" id="email" name="email" value="<?= esc(old('email')) ?>"
               required maxlength="150" autocomplete="email" inputmode="email"
               class="w-full rounded-lg border border-stone-300 px-4 py-3 text-base focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100">
    </div>

    <div>
        <label for="password" class="mb-1 block text-sm font-medium">Kata sandi</label>
        <input type="password" id="password" name="password"
               required minlength="8" maxlength="72" autocomplete="new-password"
               class="w-full rounded-lg border border-stone-300 px-4 py-3 text-base focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100">
        <p class="mt-1 text-xs text-stone-500">Minimal 8 karakter.</p>
    </div>

    <div>
        <label for="password_confirm" class="mb-1 block text-sm font-medium">Ulangi kata sandi</label>
        <input type="password" id="password_confirm" name="password_confirm"
               required minlength="8" maxlength="72" autocomplete="new-password"
               class="w-full rounded-lg border border-stone-300 px-4 py-3 text-base focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100">
    </div>

    <button type="submit" id="register-submit"
            class="w-full rounded-lg bg-emerald-800 px-4 py-3 text-base font-semibold text-white transition hover:bg-emerald-900 disabled:cursor-not-allowed disabled:opacity-60">
        Daftar
    </button>
</form>

<p class="mt-6 text-center text-sm text-stone-500">
    Sudah punya akun?
    <a href="<?= site_url('login') ?>" class="font-medium text-emerald-800 hover:underline">Masuk</a>
</p>

<script>
    // Loading state: cegah kirim ganda dan beri tahu proses sedang berjalan.
    document.getElementById('register-form').addEventListener('submit', function () {
        var button = document.getElementById('register-submit');
        button.disabled = true;
        button.textContent = 'Memproses...';
    });
</script>
<?= $this->endSection() ?>
