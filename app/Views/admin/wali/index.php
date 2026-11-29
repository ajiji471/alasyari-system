<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="space-y-4">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-xs uppercase tracking-wide text-mist/45">Data induk</p>
            <h1 class="font-display text-2xl font-semibold">Wali murid</h1>
            <p class="mt-1 text-sm text-mist/55"><?= esc(count($wali)) ?> wali terdaftar.</p>
        </div>
        <a href="<?= site_url('wali/baru') ?>" class="btn-primary">+ Tambah wali</a>
    </div>

    <?= $this->include('_flash') ?>

    <form method="get" action="<?= site_url('wali') ?>" class="glass grid gap-3 p-4 sm:grid-cols-4">
        <div class="sm:col-span-2"><label class="field-label" for="q">Cari</label><input class="field-input" id="q" name="q" value="<?= esc($filter['q']) ?>" placeholder="Nama atau username"></div>
        <div class="flex items-end gap-2"><button class="btn-primary" type="submit">Terapkan</button><a class="btn-ghost" href="<?= site_url('wali') ?>">Reset</a></div>
    </form>

    <div class="glass overflow-x-auto p-2 sm:p-4">
        <table class="data-table min-w-[640px]">
            <thead><tr><th>Nama</th><th>Username</th><th>Anak</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($wali as $w): ?>
                    <tr>
                        <td class="font-medium"><?= esc($w['nama']) ?></td>
                        <td><?= esc($w['username']) ?></td>
                        <td><?= esc($w['jumlah_anak']) ?></td>
                        <td><span class="badge <?= $w['is_active'] ? '' : 'badge-E' ?>"><?= $w['is_active'] ? 'Aktif' : 'Nonaktif' ?></span></td>
                        <td class="text-right"><a class="text-xs font-semibold text-turquoise-300 hover:underline" href="<?= site_url('wali/' . $w['id']) ?>">Kelola</a></td>
                    </tr>
                <?php endforeach ?>
                <?php if ($wali === []): ?><tr><td colspan="5" class="text-center text-mist/50">Tidak ada data.</td></tr><?php endif ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>