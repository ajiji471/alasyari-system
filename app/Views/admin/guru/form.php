<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="mx-auto max-w-xl space-y-4">
    <div>
        <p class="text-xs uppercase tracking-wide text-mist/45">Data induk</p>
        <h1 class="font-display text-2xl font-semibold"><?= $guru ? 'Ubah guru' : 'Tambah guru' ?></h1>
    </div>

    <?= $this->include('_flash') ?>

    <form method="post" action="<?= $guru ? site_url('guru/' . $guru['id']) : site_url('guru') ?>" class="glass space-y-4 p-5">
        <?= csrf_field() ?>
        <div>
            <label class="field-label" for="nama">Nama lengkap</label>
            <input class="field-input" id="nama" name="nama" required maxlength="100" value="<?= esc(old('nama', $guru['nama'] ?? '')) ?>">
        </div>
        <div>
            <label class="field-label" for="nip">NIP <span class="font-normal normal-case text-mist/40">(opsional)</span></label>
            <input class="field-input" id="nip" name="nip" maxlength="30" value="<?= esc(old('nip', $guru['nip'] ?? '')) ?>">
        </div>
        <div>
            <label class="field-label" for="username">Username</label>
            <input class="field-input" id="username" name="username" required minlength="3" maxlength="50" value="<?= esc(old('username', $guru['username'] ?? '')) ?>">
        </div>
        <?php if (! $guru): ?>
            <p class="text-xs text-mist/50">Akun dibuat otomatis dengan password awal 123.</p>
        <?php endif ?>
        <div class="flex gap-2">
            <button class="btn-primary" type="submit">Simpan</button>
            <a class="btn-ghost" href="<?= site_url('guru') ?>">Batal</a>
        </div>
    </form>

    <?php if ($guru): ?>
        <form method="post" action="<?= site_url('guru/' . $guru['id'] . '/toggle') ?>" class="glass p-5">
            <?= csrf_field() ?>
            <button class="btn-ghost" type="submit"><?= $guru['is_active'] ? 'Nonaktifkan akun' : 'Aktifkan akun' ?></button>
        </form>
    <?php endif ?>
</div>
<?= $this->endSection() ?>