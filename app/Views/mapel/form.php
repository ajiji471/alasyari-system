<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="glass mx-auto max-w-md p-5 sm:p-6">
    <p class="text-xs uppercase tracking-wide text-mist/40">Data master</p>
    <h1 class="mt-1 font-display text-xl font-semibold"><?= $row === null ? 'Tambah Mata Pelajaran' : 'Edit Mata Pelajaran' ?></h1>
    <?= $this->include('_flash') ?>
    <form action="<?= site_url($row === null ? 'mapel' : 'mapel/' . $row['id']) ?>" method="post" class="mt-5 space-y-4">
        <?= csrf_field() ?>
        <div>
            <label for="kode" class="field-label">Kode</label>
            <input type="text" id="kode" name="kode" value="<?= esc(old('kode', $row['kode'] ?? '')) ?>" class="field-input" required>
        </div>
        <div>
            <label for="nama" class="field-label">Nama</label>
            <input type="text" id="nama" name="nama" value="<?= esc(old('nama', $row['nama'] ?? '')) ?>" class="field-input" required>
        </div>
        <div class="flex items-center gap-3 pt-1">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="<?= site_url('mapel') ?>" class="btn-ghost">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>