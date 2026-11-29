<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php $hariList = ['senin' => 'Senin', 'selasa' => 'Selasa', 'rabu' => 'Rabu', 'kamis' => 'Kamis', 'jumat' => 'Jumat', 'sabtu' => 'Sabtu', 'minggu' => 'Minggu']; ?>
<div class="mx-auto max-w-xl space-y-4">
    <div>
        <p class="text-xs uppercase tracking-wide text-mist/45">Data induk</p>
        <h1 class="font-display text-2xl font-semibold"><?= $jadwal ? 'Ubah jadwal' : 'Tambah jadwal' ?></h1>
    </div>

    <?= $this->include('_flash') ?>

    <form method="post" action="<?= $jadwal ? site_url('jadwal/' . $jadwal['id']) : site_url('jadwal') ?>" class="glass space-y-4 p-5">
        <?= csrf_field() ?>
        <div>
            <label class="field-label" for="guru_id">Guru</label>
            <select class="field-input" id="guru_id" name="guru_id" required>
                <?php foreach ($guru as $g): ?>
                    <option value="<?= (int) $g['id'] ?>" <?= (int) old('guru_id', $jadwal['guru_id'] ?? 0) === (int) $g['id'] ? 'selected' : '' ?>><?= esc($g['nama']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div>
            <label class="field-label" for="pelajaran_id">Pelajaran</label>
            <select class="field-input" id="pelajaran_id" name="pelajaran_id" required>
                <?php foreach ($pelajaran as $p): ?>
                    <option value="<?= (int) $p['id'] ?>" <?= (int) old('pelajaran_id', $jadwal['pelajaran_id'] ?? 0) === (int) $p['id'] ? 'selected' : '' ?>><?= esc($p['nama']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div>
            <label class="field-label" for="kelas_id">Kelas</label>
            <select class="field-input" id="kelas_id" name="kelas_id" required>
                <?php foreach ($kelas as $k): ?>
                    <option value="<?= (int) $k['id'] ?>" <?= (int) old('kelas_id', $jadwal['kelas_id'] ?? 0) === (int) $k['id'] ? 'selected' : '' ?>><?= esc($k['tingkat']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div>
            <label class="field-label" for="hari">Hari</label>
            <select class="field-input" id="hari" name="hari" required>
                <?php foreach ($hariList as $key => $label): ?>
                    <option value="<?= $key ?>" <?= old('hari', $jadwal['hari'] ?? 'senin') === $key ? 'selected' : '' ?>><?= $label ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="field-label" for="jam_mulai">Jam mulai</label>
                <input class="field-input" id="jam_mulai" name="jam_mulai" type="time" required value="<?= esc(old('jam_mulai', $jadwal ? substr($jadwal['jam_mulai'], 0, 5) : '')) ?>">
            </div>
            <div>
                <label class="field-label" for="jam_selesai">Jam selesai</label>
                <input class="field-input" id="jam_selesai" name="jam_selesai" type="time" required value="<?= esc(old('jam_selesai', $jadwal ? substr($jadwal['jam_selesai'], 0, 5) : '')) ?>">
            </div>
        </div>
        <div class="flex gap-2">
            <button class="btn-primary" type="submit">Simpan</button>
            <a class="btn-ghost" href="<?= site_url('jadwal') ?>">Batal</a>
        </div>
    </form>

    <?php if ($jadwal): ?>
        <form method="post" action="<?= site_url('jadwal/' . $jadwal['id'] . '/hapus') ?>" class="glass p-5">
            <?= csrf_field() ?>
            <button class="btn-ghost" type="submit">Hapus jadwal</button>
        </form>
    <?php endif ?>
</div>
<?= $this->endSection() ?>