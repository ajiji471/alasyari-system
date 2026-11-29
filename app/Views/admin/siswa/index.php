<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="space-y-4">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-xs uppercase tracking-wide text-mist/45">Data induk</p>
            <h1 class="font-display text-2xl font-semibold">Siswa</h1>
            <p class="mt-1 text-sm text-mist/55"><?= esc($total) ?> siswa terdaftar.</p>
        </div>
        <a href="<?= site_url('siswa/baru') ?>" class="btn-primary">+ Tambah siswa</a>
    </div>

    <?= $this->include('_flash') ?>

    <form method="get" action="<?= site_url('siswa') ?>" class="glass grid gap-3 p-4 sm:grid-cols-5">
        <div class="sm:col-span-2"><label class="field-label" for="q">Cari</label><input class="field-input" id="q" name="q" value="<?= esc($filter['q']) ?>" placeholder="Nama atau NIS"></div>
        <div>
            <label class="field-label" for="kelas">Kelas</label>
            <select class="field-input" id="kelas" name="kelas">
                <option value="0">Semua</option>
                <?php foreach ($kelas as $k): ?>
                    <option value="<?= (int) $k['id'] ?>" <?= (int) $filter['kelas'] === (int) $k['id'] ? 'selected' : '' ?>><?= esc($k['tingkat']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div>
            <label class="field-label" for="status">Status</label>
            <select class="field-input" id="status" name="status">
                <option value="">Semua</option>
                <option value="aktif" <?= $filter['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="nonaktif" <?= $filter['status'] === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </div>
        <div class="flex items-end gap-2"><button class="btn-primary" type="submit">Terapkan</button><a class="btn-ghost" href="<?= site_url('siswa') ?>">Reset</a></div>
    </form>

    <div class="glass overflow-x-auto p-2 sm:p-4">
        <table class="data-table min-w-[640px]">
            <thead><tr><th>Nama</th><th>NIS</th><th>Kelas</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($siswa as $s): ?>
                    <tr>
                        <td class="font-medium"><?= esc($s['nama']) ?></td>
                        <td><?= esc($s['nis']) ?></td>
                        <td><?= esc($s['tingkat']) ?></td>
                        <td><span class="badge <?= $s['aktif'] ? '' : 'badge-E' ?>"><?= $s['aktif'] ? 'Aktif' : 'Nonaktif' ?></span></td>
                        <td class="text-right"><a class="text-xs font-semibold text-turquoise-300 hover:underline" href="<?= site_url('siswa/' . $s['id'] . '/edit') ?>">Ubah</a></td>
                    </tr>
                <?php endforeach ?>
                <?php if ($siswa === []): ?><tr><td colspan="5" class="text-center text-mist/50">Tidak ada data.</td></tr><?php endif ?>
            </tbody>
        </table>
    </div>

    <?php if ($pages > 1): ?>
        <div class="flex items-center justify-between text-sm text-mist/60">
            <span>Halaman <?= esc($page) ?> dari <?= esc($pages) ?></span>
            <div class="flex gap-2">
                <?php if ($page > 1): ?><a class="btn-ghost" href="<?= site_url('siswa?' . http_build_query(array_merge($filter, ['page' => $page - 1]))) ?>">Sebelumnya</a><?php endif ?>
                <?php if ($page < $pages): ?><a class="btn-ghost" href="<?= site_url('siswa?' . http_build_query(array_merge($filter, ['page' => $page + 1]))) ?>">Berikutnya</a><?php endif ?>
            </div>
        </div>
    <?php endif ?>
</div>
<?= $this->endSection() ?>