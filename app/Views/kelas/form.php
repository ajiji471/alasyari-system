<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="glass mx-auto max-w-md p-5 sm:p-6">
    <p class="text-xs uppercase tracking-wide text-mist/40">Data master</p>
    <h1 class="mt-1 font-display text-xl font-semibold"><?= $row === null ? 'Tambah Kelas' : 'Edit Kelas' ?></h1>
    <?= $this->include('_flash') ?>
    <form action="<?= site_url($row === null ? 'kelas' : 'kelas/' . $row['id']) ?>" method="post" class="mt-5 space-y-4">
        <?= csrf_field() ?>
        <div>
            <label for="nama" class="field-label">Nama kelas</label>
            <input type="text" id="nama" name="nama" value="<?= esc(old('nama', $row['nama'] ?? '')) ?>" class="field-input" required>
        </div>
        <div>
            <label for="tingkat" class="field-label">Tingkat</label>
            <input type="text" id="tingkat" name="tingkat" value="<?= esc(old('tingkat', $row['tingkat'] ?? '')) ?>" class="field-input" required>
        </div>
        <div class="flex items-center gap-3 pt-1">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="<?= site_url('kelas') ?>" class="btn-ghost">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>