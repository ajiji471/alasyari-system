<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="space-y-4">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-xs uppercase tracking-wide text-mist/45">Data induk</p>
            <h1 class="font-display text-2xl font-semibold">Guru</h1>
            <p class="mt-1 text-sm text-mist/55"><?= esc(count($guru)) ?> guru terdaftar.</p>
        </div>
        <a href="<?= site_url('guru/baru') ?>" class="btn-primary">+ Tambah guru</a>
    </div>

    <?= $this->include('_flash') ?>

    <form method="get" action="<?= site_url('guru') ?>" class="glass grid gap-3 p-4 sm:grid-cols-4">
        <div><label class="field-label" for="q">Cari</label><input class="field-input" id="q" name="q" value="<?= esc($filter['q']) ?>" placeholder="Nama, NIP, username"></div>
        <div>
            <label class="field-label" for="status">Status</label>
            <select class="field-input" id="status" name="status">
                <option value="">Semua</option>
                <option value="aktif" <?= $filter['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="nonaktif" <?= $filter['status'] === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </div>
        <div class="flex items-end gap-2"><button class="btn-primary" type="submit">Terapkan</button><a class="btn-ghost" href="<?= site_url('guru') ?>">Reset</a></div>
    </form>

    <div class="glass overflow-x-auto p-2 sm:p-4">
        <table class="data-table min-w-[640px]">
            <thead><tr><th>Nama</th><th>NIP</th><th>Username</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($guru as $g): ?>
                    <tr>
                        <td class="font-medium"><?= esc($g['nama']) ?></td>
                        <td><?= esc($g['nip'] ?? '—') ?></td>
                        <td><?= esc($g['username']) ?></td>
                        <td><span class="badge <?= $g['is_active'] ? '' : 'badge-E' ?>"><?= $g['is_active'] ? 'Aktif' : 'Nonaktif' ?></span></td>
                        <td class="text-right"><a class="text-xs font-semibold text-turquoise-300 hover:underline" href="<?= site_url('guru/' . $g['id'] . '/edit') ?>">Ubah</a></td>
                    </tr>
                <?php endforeach ?>
                <?php if ($guru === []): ?><tr><td colspan="5" class="text-center text-mist/50">Tidak ada data.</td></tr><?php endif ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>