<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="space-y-4">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-xs uppercase tracking-wide text-mist/45">Data induk</p>
            <h1 class="font-display text-2xl font-semibold">Mata pelajaran</h1>
            <p class="mt-1 text-sm text-mist/55"><?= esc(count($pelajaran)) ?> pelajaran terdaftar.</p>
        </div>
        <a href="<?= site_url('pelajaran/baru') ?>" class="btn-primary">+ Tambah pelajaran</a>
    </div>

    <?= $this->include('_flash') ?>

    <div class="glass overflow-x-auto p-2 sm:p-4">
        <table class="data-table min-w-[420px]">
            <thead><tr><th>Nama pelajaran</th><th class="text-right">Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($pelajaran as $p): ?>
                    <tr>
                        <td class="font-medium"><?= esc($p['nama']) ?></td>
                        <td class="text-right"><a class="text-xs font-semibold text-turquoise-300 hover:underline" href="<?= site_url('pelajaran/' . $p['id'] . '/edit') ?>">Ubah</a></td>
                    </tr>
                <?php endforeach ?>
                <?php if ($pelajaran === []): ?><tr><td colspan="2" class="text-center text-mist/50">Belum ada pelajaran.</td></tr><?php endif ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>