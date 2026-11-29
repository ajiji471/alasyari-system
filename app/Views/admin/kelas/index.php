<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="space-y-4">
    <div>
        <p class="text-xs uppercase tracking-wide text-mist/45">Data induk</p>
        <h1 class="font-display text-2xl font-semibold">Kelas</h1>
        <p class="mt-1 text-sm text-mist/55">Tiga tingkat tetap: 7, 8, dan 9.</p>
    </div>

    <div class="grid gap-3 sm:grid-cols-3">
        <?php foreach ($kelas as $k): ?>
            <div class="glass p-5">
                <p class="text-xs uppercase tracking-wide text-mist/45">Tingkat</p>
                <p class="mt-1 font-display text-3xl font-semibold text-turquoise-200"><?= esc($k['tingkat']) ?></p>
                <p class="mt-2 text-sm text-mist/60"><?= esc($k['jumlah']) ?> siswa aktif</p>
            </div>
        <?php endforeach ?>
    </div>
</div>
<?= $this->endSection() ?>