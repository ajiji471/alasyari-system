<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="mx-auto max-w-2xl space-y-4">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-xs uppercase tracking-wide text-mist/45">Data induk</p>
            <h1 class="font-display text-2xl font-semibold">Kenaikan kelas</h1>
            <p class="mt-1 text-sm text-mist/55">Tahun aktif: <?= esc($aktif['nama'] ?? 'belum ada') ?></p>
        </div>
        <a href="<?= site_url('tahun-ajaran') ?>" class="btn-ghost">Kembali</a>
    </div>

    <?= $this->include('_flash') ?>

    <div class="glass grid grid-cols-3 gap-3 p-5">
        <?php foreach ([7 => 'Naik ke 8', 8 => 'Naik ke 9', 9 => 'Lulus'] as $tingkat => $label): ?>
            <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                <p class="text-xs text-mist/50">Kelas <?= $tingkat ?> · <?= esc($label) ?></p>
                <p class="mt-1 font-display text-2xl font-semibold text-turquoise-200"><?= esc($counts[$tingkat] ?? 0) ?></p>
            </div>
        <?php endforeach ?>
    </div>

    <form method="post" action="<?= site_url('tahun-ajaran/kenaikan') ?>" class="glass space-y-4 p-5">
        <?= csrf_field() ?>
        <div>
            <label class="field-label" for="nama">Nama tahun ajaran baru</label>
            <input class="field-input" id="nama" name="nama" required maxlength="30" placeholder="2027/2028" value="<?= esc(old('nama')) ?>">
        </div>
        <div>
            <label class="field-label" for="semester">Semester</label>
            <select class="field-input" id="semester" name="semester">
                <option value="ganjil">Ganjil</option>
                <option value="genap">Genap</option>
            </select>
        </div>
        <label class="flex items-start gap-3 rounded-xl border border-white/10 bg-white/5 p-3 text-sm text-mist/70">
            <input type="checkbox" name="konfirmasi" value="ya" required class="mt-0.5">
            <span>Saya paham siswa kelas 9 akan dinonaktifkan dan tahun ajaran aktif berganti.</span>
        </label>
        <button class="btn-primary" type="submit">Jalankan kenaikan kelas</button>
    </form>
</div>
<?= $this->endSection() ?>