<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="mx-auto max-w-xl space-y-4">
    <div>
        <p class="text-xs uppercase tracking-wide text-mist/45">Data induk</p>
        <h1 class="font-display text-2xl font-semibold"><?= $siswa ? 'Ubah siswa' : 'Tambah siswa' ?></h1>
    </div>

    <?= $this->include('_flash') ?>

    <form method="post" action="<?= $siswa ? site_url('siswa/' . $siswa['id']) : site_url('siswa') ?>" class="glass space-y-4 p-5">
        <?= csrf_field() ?>
        <div>
            <label class="field-label" for="nis">NIS</label>
            <input class="field-input" id="nis" name="nis" required maxlength="30" value="<?= esc(old('nis', $siswa['nis'] ?? '')) ?>">
            <?php if (! $siswa): ?><p class="mt-1 text-xs text-mist/50">NIS menjadi username akun siswa.</p><?php endif ?>
        </div>
        <div>
            <label class="field-label" for="nama">Nama lengkap</label>
            <input class="field-input" id="nama" name="nama" required maxlength="100" value="<?= esc(old('nama', $siswa['nama'] ?? '')) ?>">
        </div>
        <div>
            <label class="field-label" for="kelas_id">Kelas</label>
            <select class="field-input" id="kelas_id" name="kelas_id" required>
                <?php foreach ($kelas as $k): ?>
                    <option value="<?= (int) $k['id'] ?>" <?= (int) old('kelas_id', $siswa['kelas_id'] ?? 0) === (int) $k['id'] ? 'selected' : '' ?>><?= esc($k['tingkat']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <?php if (! $siswa): ?><p class="text-xs text-mist/50">Password awal akun: 123.</p><?php endif ?>
        <div class="flex gap-2">
            <button class="btn-primary" type="submit">Simpan</button>
            <a class="btn-ghost" href="<?= site_url('siswa') ?>">Batal</a>
        </div>
    </form>

    <?php if ($siswa): ?>
        <form method="post" action="<?= site_url('siswa/' . $siswa['id'] . '/toggle') ?>" class="glass p-5">
            <?= csrf_field() ?>
            <button class="btn-ghost" type="submit"><?= $siswa['aktif'] ? 'Nonaktifkan siswa' : 'Aktifkan siswa' ?></button>
        </form>
    <?php endif ?>
</div>
<?= $this->endSection() ?>