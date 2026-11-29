<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="space-y-5">
    <div class="glass p-5 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-xs uppercase tracking-wide text-mist/40">Data master</p>
                <h1 class="font-display text-xl font-semibold">Siswa</h1>
            </div>
            <?php if ($isAdmin): ?>
                <a href="<?= site_url('siswa/baru') ?>" class="btn-primary">+ Tambah siswa</a>
            <?php endif ?>
        </div>
        <?= $this->include('_flash') ?>

        <form method="get" action="<?= site_url('siswa') ?>" class="mt-5 space-y-4">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label for="q" class="field-label">Cari nama / NIS</label>
                    <input type="text" id="q" name="q" value="<?= esc($filter['q']) ?>" class="field-input">
                </div>
                <div>
                    <label for="kecuali" class="field-label">Kecualikan nama</label>
                    <input type="text" id="kecuali" name="kecuali" value="<?= esc($filter['kecuali']) ?>" class="field-input">
                </div>
                <div>
                    <label for="lahir_dari" class="field-label">Lahir dari</label>
                    <input type="text" id="lahir_dari" name="lahir_dari" placeholder="YYYY-MM-DD" value="<?= esc($filter['lahir_dari']) ?>" class="field-input">
                </div>
                <div>
                    <label for="lahir_sampai" class="field-label">Lahir sampai</label>
                    <input type="text" id="lahir_sampai" name="lahir_sampai" placeholder="YYYY-MM-DD" value="<?= esc($filter['lahir_sampai']) ?>" class="field-input">
                </div>
            </div>
            <div>
                <p class="field-label">Kelas</p>
                <div class="flex flex-wrap gap-2">
                    <?php foreach ($kelas as $k): ?>
                        <label class="glass-input flex cursor-pointer items-center gap-2 rounded-full px-3 py-1.5 text-sm">
                            <input type="checkbox" name="kelas[]" value="<?= esc($k['id']) ?>"
                                class="accent-turquoise-500"
                                <?= in_array((string) $k['id'], array_map('strval', (array) $filter['kelas']), true) ? 'checked' : '' ?>>
                            <?= esc($k['nama']) ?>
                        </label>
                    <?php endforeach ?>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <button type="submit" class="btn-primary">Filter</button>
                <a href="<?= site_url('siswa') ?>" class="btn-ghost">Reset</a>
            </div>
        </form>
    </div>

    <div class="glass p-5 sm:p-6">
        <p class="text-sm text-mist/60"><?= count($rows) ?> siswa ditemukan.</p>
        <div class="mt-3 overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>NIS</th><th>Nama</th><th>L/P</th><th>Kelas</th><th>Tanggal lahir</th>
                        <?php if ($isAdmin): ?><th class="w-28">Aksi</th><?php endif ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td class="font-mono text-xs text-mist/70"><?= esc($row['nis']) ?></td>
                            <td class="font-medium"><?= esc($row['nama']) ?></td>
                            <td><?= esc($row['jenis_kelamin']) ?></td>
                            <td><span class="badge"><?= esc($row['nama_kelas']) ?></span></td>
                            <td class="text-mist/70"><?= esc($row['tanggal_lahir']) ?></td>
                            <?php if ($isAdmin): ?>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <a href="<?= site_url('siswa/' . $row['id'] . '/edit') ?>" class="text-sm font-semibold text-turquoise-300 hover:underline">Edit</a>
                                        <form action="<?= site_url('siswa/' . $row['id'] . '/hapus') ?>" method="post" onsubmit="return confirm('Hapus siswa ini?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="text-sm font-semibold text-danger hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            <?php endif ?>
                        </tr>
                    <?php endforeach ?>
                    <?php if ($rows === []): ?>
                        <tr><td colspan="<?= $isAdmin ? 6 : 5 ?>" class="py-8 text-center text-sm text-mist/40">Tidak ada siswa yang cocok dengan filter.</td></tr>
                    <?php endif ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>