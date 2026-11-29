<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="glass mx-auto max-w-lg p-5 sm:p-6">
    <p class="text-xs uppercase tracking-wide text-mist/40">Transaksi</p>
    <h1 class="mt-1 font-display text-xl font-semibold"><?= $row === null ? 'Input Nilai' : 'Edit Nilai' ?></h1>
    <?= $this->include('_flash') ?>
    <form action="<?= site_url($row === null ? 'nilai' : 'nilai/' . $row['id']) ?>" method="post" class="mt-5 space-y-4">
        <?= csrf_field() ?>
        <div>
            <label for="siswa_id" class="field-label">Siswa</label>
            <select id="siswa_id" name="siswa_id" class="field-input">
                <?php foreach ($siswa as $s): ?>
                    <option value="<?= esc($s['id']) ?>" <?= (string) old('siswa_id', $row['siswa_id'] ?? '') === (string) $s['id'] ? 'selected' : '' ?>>
                        <?= esc($s['nis'] . ' — ' . $s['nama']) ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>
        <div>
            <label for="mapel_id" class="field-label">Mata pelajaran</label>
            <select id="mapel_id" name="mapel_id" class="field-input">
                <?php foreach ($mapel as $m): ?>
                    <option value="<?= esc($m['id']) ?>" <?= (string) old('mapel_id', $row['mapel_id'] ?? '') === (string) $m['id'] ? 'selected' : '' ?>>
                        <?= esc($m['nama']) ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="nilai" class="field-label">Nilai (0–100)</label>
                <input type="text" id="nilai" name="nilai" value="<?= esc(old('nilai', $row['nilai'] ?? '')) ?>" class="field-input" required>
            </div>
            <div>
                <label for="tanggal" class="field-label">Tanggal</label>
                <input type="text" id="tanggal" name="tanggal" placeholder="YYYY-MM-DD" value="<?= esc(old('tanggal', $row['tanggal'] ?? '')) ?>" class="field-input" required>
            </div>
        </div>
        <div class="flex items-center gap-3 pt-1">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="<?= site_url('nilai') ?>" class="btn-ghost">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>