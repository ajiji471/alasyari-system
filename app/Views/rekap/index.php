<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="space-y-5">
    <div class="glass p-5 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-xs uppercase tracking-wide text-mist/40">Laporan</p>
                <h1 class="font-display text-xl font-semibold">Rekap</h1>
            </div>
        </div>
        <?= $this->include('_flash') ?>

        <form method="get" action="<?= site_url('rekap') ?>" class="mt-5 space-y-4">
            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="q" class="field-label">Cari nama / NIS</label>
                    <input type="text" id="q" name="q" value="<?= esc($filter['q']) ?>" class="field-input">
                </div>
                <div>
                    <label for="rate_dari" class="field-label">Rata-rata nilai dari</label>
                    <input type="text" id="rata_dari" name="rata_dari" value="<?= esc($filter['rata_dari']) ?>" class="field-input">
                </div>
                <div>
                    <label for="rata_sampai" class="field-label">sampai</label>
                    <input type="text" id="rata_sampai" name="rata_sampai" value="<?= esc($filter['rata_sampai']) ?>" class="field-input">
                </div>
            </div>
            <div>
                <p class="field-label">Kelas</p>
                <div class="flex flex-wrap gap-2">
                    <?php foreach ($kelas as $k): ?>
                        <label class="glass-input flex cursor-pointer items-center gap-2 rounded-full px-3 py-1.5 text-sm">
                            <input type="checkbox" name="kelas[]" value="<?= esc($k['id']) ?>" class="accent-turquoise-500"
                                <?= in_array((string) $k['id'], array_map('strval', (array) $filter['kelas']), true) ? 'checked' : '' ?>>
                            <?= esc($k['nama']) ?>
                        </label>
                    <?php endforeach ?>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <button type="submit" class="btn-primary">Filter</button>
                <a href="<?= site_url('rekap') ?>" class="btn-ghost">Reset</a>
            </div>
        </form>
    </div>

    <div class="glass p-5 sm:p-6">
        <h2 class="font-display text-base font-semibold">Rekap nilai</h2>
        <p class="mt-1 text-sm text-mist/60"><?= count($nilai) ?> siswa ditampilkan.</p>
        <div class="mt-3 overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr><th>NIS</th><th>Siswa</th><th>Kelas</th><th>Jumlah</th><th>Total</th><th>Rata-rata</th><th>Tertinggi</th><th>Terendah</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($nilai as $row): ?>
                        <tr>
                            <td class="font-mono text-xs text-mist/70"><?= esc($row['nis']) ?></td>
                            <td class="font-medium"><?= esc($row['nama_siswa']) ?></td>
                            <td><span class="badge"><?= esc($row['nama_kelas']) ?></span></td>
                            <td><?= esc($row['jumlah_nilai']) ?></td>
                            <td><?= esc($row['total_nilai']) ?></td>
                            <td class="font-display font-semibold text-turquoise-200"><?= esc($row['rata_nilai']) ?></td>
                            <td><?= esc($row['nilai_tertinggi'] ?? '-') ?></td>
                            <td><?= esc($row['nilai_terendah'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach ?>
                    <?php if ($nilai === []): ?>
                        <tr><td colspan="8" class="py-8 text-center text-sm text-mist/40">Tidak ada siswa yang cocok.</td></tr>
                    <?php endif ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="glass p-5 sm:p-6">
        <h2 class="font-display text-base font-semibold">Rekap absensi</h2>
        <div class="mt-3 overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr><th>NIS</th><th>Siswa</th><th>Kelas</th><th>Total</th><th>Hadir</th><th>Sakit</th><th>Izin</th><th>Alpa</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($absensi as $row): ?>
                        <tr>
                            <td class="font-mono text-xs text-mist/70"><?= esc($row['nis']) ?></td>
                            <td class="font-medium"><?= esc($row['nama_siswa']) ?></td>
                            <td><span class="badge"><?= esc($row['nama_kelas']) ?></span></td>
                            <td><?= esc($row['total_absensi']) ?></td>
                            <td><span class="badge badge-hadir"><?= esc($row['hadir']) ?></span></td>
                            <td><span class="badge badge-sakit"><?= esc($row['sakit']) ?></span></td>
                            <td><span class="badge badge-izin"><?= esc($row['izin']) ?></span></td>
                            <td><span class="badge badge-alpa"><?= esc($row['alpa']) ?></span></td>
                        </tr>
                    <?php endforeach ?>
                    <?php if ($absensi === []): ?>
                        <tr><td colspan="8" class="py-8 text-center text-sm text-mist/40">Tidak ada data absensi.</td></tr>
                    <?php endif ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>