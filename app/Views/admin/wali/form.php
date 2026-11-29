<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="mx-auto max-w-xl space-y-4">
    <div>
        <p class="text-xs uppercase tracking-wide text-mist/45">Data induk</p>
        <h1 class="font-display text-2xl font-semibold">Tambah wali</h1>
    </div>

    <?= $this->include('_flash') ?>

    <form method="post" action="<?= site_url('wali') ?>" class="glass space-y-4 p-5">
        <?= csrf_field() ?>
        <div>
            <label class="field-label" for="nama">Nama lengkap</label>
            <input class="field-input" id="nama" name="nama" required maxlength="100" value="<?= esc(old('nama')) ?>">
        </div>
        <p class="text-xs text-mist/50">Username dibuat otomatis dari nama depan. Password awal: 123.</p>
        <div class="flex gap-2">
            <button class="btn-primary" type="submit">Simpan</button>
            <a class="btn-ghost" href="<?= site_url('wali') ?>">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>