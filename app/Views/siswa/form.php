<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="glass mx-auto max-w-lg p-5 sm:p-6">
    <p class="text-xs uppercase tracking-wide text-mist/40">Data master</p>
    <h1 class="mt-1 font-display text-xl font-semibold"><?= $row === null ? 'Tambah Siswa' : 'Edit Siswa' ?></h1>
    <?= $this->include('_flash') ?>
    <form action="<?= site_url($row === null ? 'siswa' : 'siswa/' . $row['id']) ?>" method="post" class="mt-5 space-y-4">
        <?= csrf_field() ?>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="nis" class="field-label">NIS</label>
                <input type="text" id="nis" name="nis" value="<?= esc(old('nis', $row['nis'] ?? '')) ?>" class="field-input" required>
            </div>
            <div>
                <label for="tanggal_lahir" class="field-label">Tanggal lahir</label>
                <input type="text" id="tanggal_lahir" name="tanggal_lahir" placeholder="YYYY-MM-DD" value="<?= esc(old('tanggal_lahir', $row['tanggal_lahir'] ?? '')) ?>" class="field-input" required>
            </div>
        </div>
        <div>
            <label for="nama" class="field-label">Nama</label>
            <input type="text" id="nama" name="nama" value="<?= esc(old('nama', $row['nama'] ?? '')) ?>" class="field-input" required>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="jenis_kelamin" class="field-label">Jenis kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin" class="field-input">
                    <option value="L" <?= old('jenis_kelamin', $row['jenis_kelamin'] ?? '') === 'L' ? 'selected' : '' ?>>L</option>
                    <option value="P" <?= old('jenis_kelamin', $row['jenis_kelamin'] ?? '') === 'P' ? 'selected' : '' ?>>P</option>
                </select>
            </div>
            <div>
                <label for="kelas_id" class="field-label">Kelas</label>
                <select id="kelas_id" name="kelas_id" class="field-input">
                    <?php foreach ($kelas as $k): ?>
                        <option value="<?= esc($k['id']) ?>" <?= (string) old('kelas_id', $row['kelas_id'] ?? '') === (string) $k['id'] ? 'selected' : '' ?>>
                            <?= esc($k['nama']) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>
        </div>
        <div>
            <label for="alamat" class="field-label">Alamat</label>
            <input type="text" id="alamat" name="alamat" value="<?= esc(old('alamat', $row['alamat'] ?? '')) ?>" class="field-input">
        </div>
        <div class="flex items-center gap-3 pt-1">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="<?= site_url('siswa') ?>" class="btn-ghost">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>