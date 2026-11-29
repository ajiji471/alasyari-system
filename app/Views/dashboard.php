<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="space-y-5">
    <div class="glass p-6 sm:p-8">
        <p class="text-xs uppercase tracking-wide text-mist/45">Dashboard</p>
        <h1 class="mt-1 font-display text-2xl font-semibold sm:text-3xl">Selamat datang, <?= esc($nama) ?></h1>
        <p class="mt-2 text-sm text-mist/60">Anda masuk sebagai <span class="badge"><?= esc($role) ?></span>. Pilih menu di samping untuk mulai bekerja.</p>
    </div>

    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
        <?php foreach ($stats as $s): ?>
            <a href="<?= site_url($s['href']) ?>" class="glass glass-dark block p-4 transition hover:border-turquoise-400/40">
                <p class="text-xs text-mist/50"><?= esc($s['label']) ?></p>
                <p class="mt-1 font-display text-2xl font-semibold text-turquoise-200"><?= esc($s['value']) ?></p>
            </a>
        <?php endforeach ?>
    </div>

    <div class="glass p-6">
        <h2 class="font-display text-base font-semibold">Alur kerja</h2>
        <div class="mt-4 grid gap-3 sm:grid-cols-2">
            <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                <p class="text-sm font-semibold text-turquoise-200">Data master</p>
                <p class="mt-1 text-xs text-mist/55">Kelola kelas, mata pelajaran, dan data siswa.</p>
            </div>
            <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                <p class="text-sm font-semibold text-turquoise-200">Transaksi</p>
                <p class="mt-1 text-xs text-mist/55">Catat nilai dan kehadiran siswa setiap hari.</p>
            </div>
            <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                <p class="text-sm font-semibold text-turquoise-200">Rekap</p>
                <p class="mt-1 text-xs text-mist/55">Pantau ringkasan nilai dan kehadiran per siswa.</p>
            </div>
            <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                <p class="text-sm font-semibold text-turquoise-200">Jejak data</p>
                <p class="mt-1 text-xs text-mist/55">Riwayat perubahan nilai tercatat otomatis.</p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>