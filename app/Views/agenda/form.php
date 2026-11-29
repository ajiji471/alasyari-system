<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="mx-auto max-w-2xl space-y-4">
    <div>
        <p class="text-xs uppercase tracking-wide text-mist/45">Kegiatan belajar</p>
        <h1 class="font-display text-2xl font-semibold">Agenda baru</h1>
        <p class="mt-1 text-sm text-mist/55">Isi pertemuan hari ini, lalu lanjutkan ke absensi dan poin siswa.</p>
    </div>

    <?= $this->include('_flash') ?>

    <form method="post" action="<?= site_url('agenda') ?>" class="glass space-y-4 p-5">
        <?= csrf_field() ?>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="field-label" for="kelas_id">Kelas</label>
                <select class="field-input" id="kelas_id" name="kelas_id" required>
                    <option value="">Pilih kelas</option>
                    <?php foreach ($kelas as $k): ?>
                        <option value="<?= esc($k['id']) ?>" <?= (string) old('kelas_id') === (string) $k['id'] ? 'selected' : '' ?>>Kelas <?= esc($k['tingkat']) ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <div>
                <label class="field-label" for="pelajaran_id">Pelajaran</label>
                <select class="field-input" id="pelajaran_id" name="pelajaran_id" required>
                    <option value="">Pilih pelajaran</option>
                    <?php foreach ($pelajaran as $p): ?>
                        <option value="<?= esc($p['id']) ?>" <?= (string) old('pelajaran_id') === (string) $p['id'] ? 'selected' : '' ?>><?= esc($p['nama']) ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <div>
                <label class="field-label" for="tanggal">Tanggal</label>
                <input class="field-input" id="tanggal" name="tanggal" type="date" required value="<?= esc(old('tanggal', date('Y-m-d'))) ?>">
            </div>
            <div>
                <label class="field-label" for="jam_mulai">Jam mulai</label>
                <input class="field-input" id="jam_mulai" name="jam_mulai" type="time" required value="<?= esc(old('jam_mulai', date('H:i'))) ?>">
            </div>
        </div>
        <div>
            <label class="field-label" for="materi_hari_ini">Materi hari ini</label>
            <textarea class="field-input min-h-[5rem]" id="materi_hari_ini" name="materi_hari_ini" required><?= esc(old('materi_hari_ini')) ?></textarea>
        </div>
        <div>
            <label class="field-label" for="materi_selanjutnya">Materi pertemuan berikutnya <span class="normal-case text-mist/40">(opsional)</span></label>
            <textarea class="field-input min-h-[4rem]" id="materi_selanjutnya" name="materi_selanjutnya"><?= esc(old('materi_selanjutnya')) ?></textarea>
        </div>
        <div class="flex gap-2">
            <button class="btn-primary" type="submit">Simpan agenda</button>
            <a class="btn-ghost" href="<?= site_url('agenda') ?>">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>