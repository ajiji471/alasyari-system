<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="mx-auto max-w-xl space-y-4">
    <div>
        <p class="text-xs uppercase tracking-wide text-mist/45">Data induk</p>
        <h1 class="font-display text-2xl font-semibold"><?= $pelajaran ? 'Ubah pelajaran' : 'Tambah pelajaran' ?></h1>
    </div>

    <?= $this->include('_flash') ?>

    <form method="post" action="<?= $pelajaran ? site_url('pelajaran/' . $pelajaran['id']) : site_url('pelajaran') ?>" class="glass space-y-4 p-5">
        <?= csrf_field() ?>
        <div>
            <label class="field-label" for="nama">Nama pelajaran</label>
            <input class="field-input" id="nama" name="nama" required maxlength="100" value="<?= esc(old('nama', $pelajaran['nama'] ?? '')) ?>">
        </div>
        <div class="flex gap-2">
            <button class="btn-primary" type="submit">Simpan</button>
            <a class="btn-ghost" href="<?= site_url('pelajaran') ?>">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>