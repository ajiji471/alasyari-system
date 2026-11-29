<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php $roleLabel = ['admin' => 'Administrator', 'guru' => 'Guru', 'wali' => 'Wali Murid', 'murid' => 'Murid'][$role] ?? ucfirst($role); ?>
<div class="space-y-5">
    <div class="glass p-6 sm:p-8">
        <p class="text-xs uppercase tracking-wide text-mist/45">Dashboard</p>
        <h1 class="mt-1 font-display text-2xl font-semibold sm:text-3xl">Selamat datang, <?= esc($nama) ?></h1>
        <p class="mt-2 text-sm text-mist/60">
            Anda masuk sebagai <span class="badge"><?= esc($roleLabel) ?></span><?= $tahun ? ' · Tahun ajaran ' . esc($tahun) : '' ?>.
        </p>
    </div>

    <?php if (in_array($role, ['admin', 'guru'], true)): ?>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
            <?php foreach ($stats as $s): ?>
                <div class="glass glass-dark p-4">
                    <p class="text-xs text-mist/50"><?= esc($s['label']) ?></p>
                    <p class="mt-1 font-display text-2xl font-semibold text-turquoise-200"><?= esc($s['value']) ?></p>
                </div>
            <?php endforeach ?>
        </div>

        <div class="glass p-6">
            <h2 class="font-display text-base font-semibold">Ringkasan madrasah</h2>
            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                    <p class="text-sm font-semibold text-turquoise-200">Absensi guru</p>
                    <p class="mt-1 text-xs text-mist/55">Kehadiran harian guru lewat pemindaian QR.</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                    <p class="text-sm font-semibold text-turquoise-200">Agenda kelas</p>
                    <p class="mt-1 text-xs text-mist/55">Catatan materi, kehadiran siswa, dan poin tiap pertemuan.</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                    <p class="text-sm font-semibold text-turquoise-200">Peringkat</p>
                    <p class="mt-1 text-xs text-mist/55">Poin siswa dan kelas diperbarui setiap hari.</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                    <p class="text-sm font-semibold text-turquoise-200">Portal keluarga</p>
                    <p class="mt-1 text-xs text-mist/55">Wali dan murid memantau kehadiran serta poin.</p>
                </div>
            </div>
        </div>
    <?php elseif ($role === 'wali'): ?>
        <div class="glass p-6">
            <h2 class="font-display text-base font-semibold">Anak saya</h2>
            <?php if ($children === []): ?>
                <p class="mt-3 text-sm text-mist/55">Belum ada data anak yang tertaut ke akun ini.</p>
            <?php else: ?>
                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    <?php foreach ($children as $child): ?>
                        <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <p class="font-display text-lg font-semibold text-turquoise-200"><?= esc($child['nama']) ?></p>
                            <p class="mt-1 text-xs text-mist/55">Kelas <?= esc($child['tingkat']) ?> · NIS <?= esc($child['nis']) ?></p>
                            <p class="mt-3 text-sm text-mist/70">Poin tahun ini <span class="font-semibold text-turquoise-300"><?= esc($child['poin']) ?></span></p>
                        </div>
                    <?php endforeach ?>
                </div>
            <?php endif ?>
        </div>
    <?php elseif ($role === 'murid'): ?>
        <div class="glass p-6">
            <h2 class="font-display text-base font-semibold">Data saya</h2>
            <?php if ($self === null): ?>
                <p class="mt-3 text-sm text-mist/55">Data murid belum tersedia.</p>
            <?php else: ?>
                <div class="mt-4 rounded-xl border border-white/10 bg-white/5 p-4">
                    <p class="font-display text-lg font-semibold text-turquoise-200"><?= esc($self['nama']) ?></p>
                    <p class="mt-1 text-xs text-mist/55">Kelas <?= esc($self['tingkat']) ?> · NIS <?= esc($self['nis']) ?></p>
                    <p class="mt-3 text-sm text-mist/70">Poin tahun ini <span class="font-semibold text-turquoise-300"><?= esc($self['poin']) ?></span></p>
                </div>
            <?php endif ?>
        </div>
    <?php endif ?>
</div>
<?= $this->endSection() ?>