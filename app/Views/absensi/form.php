<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="glass mx-auto max-w-lg p-5 sm:p-6">
    <p class="text-xs uppercase tracking-wide text-mist/40">Transaksi</p>
    <h1 class="mt-1 font-display text-xl font-semibold">Input Absensi</h1>
    <?= $this->include('_flash') ?>
    <form action="<?= site_url('absensi') ?>" method="post" class="mt-5 space-y-4">
        <?= csrf_field() ?>
        <div>
            <label for="siswa_id" class="field-label">Siswa</label>
            <select id="siswa_id" name="siswa_id" class="field-input">
                <?php foreach ($siswa as $s): ?>
                    <option value="<?= esc($s['id']) ?>" <?= (string) old('siswa_id') === (string) $s['id'] ? 'selected' : '' ?>>
                        <?= esc($s['nis'] . ' — ' . $s['nama']) ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="tanggal" class="field-label">Tanggal</label>
                <input type="text" id="tanggal" name="tanggal" placeholder="YYYY-MM-DD" value="<?= esc(old('tanggal', date('Y-m-d'))) ?>" class="field-input" required>
            </div>
            <div>
                <label for="status" class="field-label">Status</label>
                <select id="status" name="status" class="field-input">
                    <?php foreach (['H' => 'Hadir', 'S' => 'Sakit', 'I' => 'Izin', 'A' => 'Alpa'] as $kode => $label): ?>
                        <option value="<?= $kode ?>" <?= old('status', 'H') === $kode ? 'selected' : '' ?>><?= $kode ?> — <?= $label ?></option>
                    <?php endforeach ?>
                </select>
            </div>
        </div>
        <div>
            <label for="keterangan" class="field-label">Keterangan (opsional)</label>
            <input type="text" id="keterangan" name="keterangan" value="<?= esc(old('keterangan')) ?>" class="field-input">
        </div>
        <div class="flex items-center gap-3 pt-1">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="<?= site_url('absensi') ?>" class="btn-ghost">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>