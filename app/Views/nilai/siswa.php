<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="space-y-4">
    <div>
        <a href="<?= site_url('nilai/rekap') ?>" class="text-xs font-semibold text-turquoise-300 hover:underline">&larr; Rekap nilai</a>
        <h1 class="mt-1 font-display text-2xl font-semibold"><?= esc($siswa['nama']) ?></h1>
        <p class="mt-1 text-sm text-mist/55">Kelas <?= esc($siswa['tingkat']) ?> · <?= esc($siswa['nis']) ?><?= (int) $siswa['aktif'] === 0 ? ' · Tidak aktif' : '' ?></p>
    </div>

    <div class="grid gap-3 sm:grid-cols-3">
        <div class="glass px-4 py-3">
            <p class="text-xs text-mist/50">Jumlah nilai</p>
            <p class="font-display text-2xl font-semibold"><?= esc((string) $jumlah) ?></p>
        </div>
        <div class="glass px-4 py-3">
            <p class="text-xs text-mist/50">Rata-rata keseluruhan</p>
            <p class="font-display text-2xl font-semibold"><?= $rata === null ? '—' : esc(number_format($rata, 2, ',', '.')) ?></p>
        </div>
        <div class="glass px-4 py-3">
            <p class="text-xs text-mist/50">Mata pelajaran dinilai</p>
            <p class="font-display text-2xl font-semibold"><?= esc((string) count($perMapel)) ?></p>
        </div>
    </div>

    <?php if ($perMapel !== []): ?>
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($perMapel as $mapel => $data): ?>
                <div class="glass px-4 py-3">
                    <p class="text-xs text-mist/50"><?= esc($mapel) ?></p>
                    <p class="mt-1 font-display text-xl font-semibold"><?= esc(number_format($data['rata'], 2, ',', '.')) ?></p>
                    <p class="text-xs text-mist/45"><?= esc((string) $data['jumlah']) ?> nilai</p>
                </div>
            <?php endforeach ?>
        </div>
    <?php endif ?>

    <div class="glass overflow-x-auto p-2 sm:p-4">
        <h2 class="px-2 pt-1 font-display text-lg font-semibold">Riwayat nilai</h2>
        <table class="data-table mt-2 min-w-[640px]">
            <thead>
                <tr><th>Tanggal</th><th>Pelajaran</th><th>Guru</th><th class="text-right">Nilai</th><th>Catatan</th></tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td class="whitespace-nowrap text-sm"><?= esc(date('d/m/Y', strtotime($r['tanggal']))) ?><span class="ml-2 text-xs text-mist/40"><?= esc(substr((string) $r['jam_mulai'], 0, 5)) ?></span></td>
                        <td><?= esc($r['pelajaran']) ?></td>
                        <td class="text-sm text-mist/70"><?= esc($r['guru']) ?></td>
                        <td class="text-right font-semibold"><?= esc(number_format((float) $r['nilai'], 2, ',', '.')) ?></td>
                        <td class="text-sm text-mist/70"><?= esc((string) ($r['catatan'] ?? '')) ?: '<span class="text-mist/40">—</span>' ?></td>
                    </tr>
                <?php endforeach ?>
                <?php if ($rows === []): ?>
                    <tr><td colspan="5" class="text-center text-mist/50">Belum ada nilai untuk siswa ini.</td></tr>
                <?php endif ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>