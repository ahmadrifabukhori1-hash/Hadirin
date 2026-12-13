<?= $this->extend('layouts/auth') ?>

<?= $this->section('title') ?>Masuk<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h2 class="mb-6 text-xl font-semibold">Masuk ke akun Anda</h2>

<form action="<?= site_url('login') ?>" method="post" class="space-y-4" id="login-form">
    <?= csrf_field() ?>

    <div>
        <label for="email" class="mb-1 block text-sm font-medium">Email</label>
        <input type="email" id="email" name="email" value="<?= esc(old('email')) ?>"
               required autocomplete="email" inputmode="email"
               class="w-full rounded-lg border border-stone-300 px-4 py-3 text-base focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100">
    </div>

    <div>
        <label for="password" class="mb-1 block text-sm font-medium">Kata sandi</label>
        <input type="password" id="password" name="password"
               required autocomplete="current-password"
               class="w-full rounded-lg border border-stone-300 px-4 py-3 text-base focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100">
    </div>

    <button type="submit" id="login-submit"
            class="w-full rounded-lg bg-emerald-800 px-4 py-3 text-base font-semibold text-white transition hover:bg-emerald-900 disabled:cursor-not-allowed disabled:opacity-60">
        Masuk
    </button>
</form>

<p class="mt-6 text-center text-sm text-stone-500">
    Belum punya akun?
    <a href="<?= site_url('register') ?>" class="font-medium text-emerald-800 hover:underline">Daftar</a>
</p>

<script>
    // Loading state: cegah kirim ganda dan beri tahu proses sedang berjalan.
    document.getElementById('login-form').addEventListener('submit', function () {
        var button = document.getElementById('login-submit');
        button.disabled = true;
        button.textContent = 'Memproses...';
    });
</script>
<?= $this->endSection() ?>
