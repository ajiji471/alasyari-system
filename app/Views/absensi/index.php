<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php
$labelStatus = ['H' => 'Hadir', 'S' => 'Sakit', 'I' => 'Izin', 'A' => 'Alpa'];
$badgeStatus = ['H' => 'hadir', 'S' => 'sakit', 'I' => 'izin', 'A' => 'alpa'];
?>
<div class="space-y-5">
    <div class="glass p-5 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-xs uppercase tracking-wide text-mist/40">Transaksi</p>
                <h1 class="font-display text-xl font-semibold">Absensi</h1>
            </div>
            <a href="<?= site_url('absensi/baru') ?>" class="btn-primary">+ Tambah absensi</a>
        </div>
        <?= $this->include('_flash') ?>

        <form method="get" action="<?= site_url('absensi') ?>" class="mt-5 flex flex-wrap items-end gap-3">
            <div>
                <label for="tanggal" class="field-label">Tanggal</label>
                <input type="text" id="tanggal" name="tanggal" placeholder="YYYY-MM-DD" value="<?= esc($tanggal) ?>" class="field-input w-48">
            </div>
            <button type="submit" class="btn-primary">Tampilkan</button>
        </form>
    </div>

    <div class="glass p-5 sm:p-6">
        <p class="text-sm text-mist/60"><?= count($rows) ?> absensi pada <?= esc($tanggal) ?>.</p>
        <div class="mt-3 overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr><th>NIS</th><th>Siswa</th><th>Kelas</th><th>Status</th><th>Keterangan</th><?php if ($isAdmin): ?><th class="w-24">Aksi</th><?php endif ?></tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td class="font-mono text-xs text-mist/70"><?= esc($row['nis']) ?></td>
                            <td class="font-medium"><?= esc($row['nama_siswa']) ?></td>
                            <td><span class="badge"><?= esc($row['nama_kelas']) ?></span></td>
                            <td><span class="badge badge-<?= esc($badgeStatus[$row['status']] ?? 'hadir') ?>"><?= esc($labelStatus[$row['status']] ?? $row['status']) ?></span></td>
                            <td class="text-mist/70"><?= esc($row['keterangan'] ?? '') ?></td>
                            <?php if ($isAdmin): ?>
                                <td>
                                    <form action="<?= site_url('absensi/' . $row['id'] . '/hapus') ?>" method="post" onsubmit="return confirm('Hapus absensi ini?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="text-sm font-semibold text-danger hover:underline">Hapus</button>
                                    </form>
                                </td>
                            <?php endif ?>
                        </tr>
                    <?php endforeach ?>
                    <?php if ($rows === []): ?>
                        <tr><td colspan="<?= $isAdmin ? 6 : 5 ?>" class="py-8 text-center text-sm text-mist/40">Tidak ada absensi pada tanggal ini.</td></tr>
                    <?php endif ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>