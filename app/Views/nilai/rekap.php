<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="space-y-4">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <p class="text-xs uppercase tracking-wide text-mist/45">Penilaian</p>
            <h1 class="font-display text-2xl font-semibold">Rekap nilai</h1>
            <p class="mt-1 text-sm text-mist/55">Rata-rata nilai harian per siswa dan mata pelajaran.</p>
        </div>
        <div class="flex flex-wrap gap-2 text-xs">
            <span class="badge"><?= esc((string) (int) ($summary['jumlah'] ?? 0)) ?> nilai</span>
            <span class="badge"><?= esc((string) (int) ($summary['siswa'] ?? 0)) ?> siswa</span>
        </div>
    </div>

    <?= $this->include('_flash') ?>

    <form method="get" action="<?= site_url('nilai/rekap') ?>" class="glass grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-5">
        <div>
            <label class="field-label" for="kelas_id">Kelas</label>
            <select class="field-input" id="kelas_id" name="kelas_id">
                <option value="">Semua kelas</option>
                <?php foreach ($kelas as $k): ?>
                    <option value="<?= esc($k['id']) ?>" <?= (int) $filter['kelas_id'] === (int) $k['id'] ? 'selected' : '' ?>>Kelas <?= esc($k['tingkat']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div>
            <label class="field-label" for="pelajaran_id">Mata pelajaran</label>
            <select class="field-input" id="pelajaran_id" name="pelajaran_id">
                <option value="">Semua pelajaran</option>
                <?php foreach ($pelajaran as $p): ?>
                    <option value="<?= esc($p['id']) ?>" <?= (int) $filter['pelajaran_id'] === (int) $p['id'] ? 'selected' : '' ?>><?= esc($p['nama']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div>
            <label class="field-label" for="dari">Dari tanggal</label>
            <input class="field-input" type="date" id="dari" name="dari" value="<?= esc($filter['dari']) ?>">
        </div>
        <div>
            <label class="field-label" for="sampai">Sampai tanggal</label>
            <input class="field-input" type="date" id="sampai" name="sampai" value="<?= esc($filter['sampai']) ?>">
        </div>
        <div class="flex items-end gap-2">
            <button class="btn-primary" type="submit">Terapkan</button>
            <a class="btn-ghost" href="<?= site_url('nilai/rekap') ?>">Reset</a>
        </div>
    </form>

    <div class="glass overflow-x-auto p-2 sm:p-4">
        <div class="flex flex-wrap items-center justify-between gap-2 px-2 pt-1">
            <h2 class="font-display text-lg font-semibold">Rincian</h2>
            <p class="text-xs text-mist/45">Rata-rata keseluruhan <?= $summary['rata'] === null ? '—' : esc(number_format((float) $summary['rata'], 2, ',', '.')) ?></p>
        </div>
        <table class="data-table mt-2 min-w-[720px]">
            <thead>
                <tr>
                    <th>Siswa</th>
                    <th>Kelas</th>
                    <th>Pelajaran</th>
                    <th class="text-right">Jumlah</th>
                    <th class="text-right">Rata-rata</th>
                    <th class="text-right">Rentang</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td class="font-medium">
                            <a href="<?= site_url('nilai/siswa/' . $r['siswa_id']) ?>" class="text-turquoise-300 hover:underline"><?= esc($r['nama']) ?></a>
                            <span class="ml-2 text-xs text-mist/40"><?= esc($r['nis']) ?></span>
                        </td>
                        <td><?= esc($r['tingkat']) ?></td>
                        <td><?= esc($r['pelajaran']) ?></td>
                        <td class="text-right"><?= esc((string) (int) $r['jumlah']) ?></td>
                        <td class="text-right font-semibold"><?= esc(number_format((float) $r['rata'], 2, ',', '.')) ?></td>
                        <td class="text-right text-xs text-mist/60"><?= esc(number_format((float) $r['terendah'], 2, ',', '.')) ?>–<?= esc(number_format((float) $r['tertinggi'], 2, ',', '.')) ?></td>
                    </tr>
                <?php endforeach ?>
                <?php if ($rows === []): ?>
                    <tr><td colspan="6" class="text-center text-mist/50">Belum ada nilai pada filter ini.</td></tr>
                <?php endif ?>
            </tbody>
        </table>
        <?php if (count($rows) >= 300): ?>
            <p class="px-2 py-2 text-xs text-mist/40">Menampilkan maksimal 300 baris. Persempit filter bila perlu.</p>
        <?php endif ?>
    </div>
</div>
<?= $this->endSection() ?>