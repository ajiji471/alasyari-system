<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="mx-auto max-w-xl space-y-4">
    <div>
        <p class="text-xs uppercase tracking-wide text-mist/45">Data induk</p>
        <h1 class="font-display text-2xl font-semibold"><?= $user ? 'Ubah pengguna' : 'Admin baru' ?></h1>
    </div>

    <?= $this->include('_flash') ?>

    <form method="post" action="<?= $user ? site_url('users/' . $user['id']) : site_url('users') ?>" class="glass space-y-4 p-5">
        <?= csrf_field() ?>
        <div>
            <label class="field-label" for="username">Username</label>
            <input class="field-input" id="username" name="username" required minlength="3" maxlength="50"
                   value="<?= esc(old('username', $user['username'] ?? '')) ?>">
        </div>
        <?php if (! $user): ?>
            <div>
                <label class="field-label" for="password">Password awal</label>
                <input class="field-input" id="password" name="password" type="text" placeholder="Kosongkan untuk 123">
            </div>
        <?php endif ?>
        <div class="flex gap-2">
            <button class="btn-primary" type="submit">Simpan</button>
            <a class="btn-ghost" href="<?= site_url('users') ?>">Batal</a>
        </div>
    </form>

    <?php if ($user): ?>
        <form method="post" action="<?= site_url('users/' . $user['id'] . '/reset') ?>" class="glass space-y-3 p-5">
            <?= csrf_field() ?>
            <h2 class="font-display text-base font-semibold">Reset password</h2>
            <div>
                <label class="field-label" for="password">Password baru</label>
                <input class="field-input" id="password" name="password" type="text" placeholder="Kosongkan untuk 123">
            </div>
            <button class="btn-ghost" type="submit">Reset password</button>
        </form>

        <?php if ((int) $user['id'] !== (int) session()->get('user_id')): ?>
            <form method="post" action="<?= site_url('users/' . $user['id'] . '/toggle') ?>" class="glass p-5">
                <?= csrf_field() ?>
                <button class="btn-ghost" type="submit"><?= $user['is_active'] ? 'Nonaktifkan akun' : 'Aktifkan akun' ?></button>
            </form>
        <?php endif ?>
    <?php endif ?>
</div>
<?= $this->endSection() ?>