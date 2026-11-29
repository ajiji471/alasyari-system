<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="glass p-5 sm:p-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-xs uppercase tracking-wide text-mist/40">Data master</p>
            <h1 class="font-display text-xl font-semibold">Kelas</h1>
        </div>
        <a href="<?= site_url('kelas/baru') ?>" class="btn-primary">+ Tambah kelas</a>
    </div>
    <?= $this->include('_flash') ?>

    <div class="mt-5 overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr><th>Nama</th><th>Tingkat</th><th class="w-32">Aksi</th></tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td class="font-medium"><?= esc($row['nama']) ?></td>
                        <td><span class="badge">Tingkat <?= esc($row['tingkat']) ?></span></td>
                        <td>
                            <div class="flex items-center gap-3">
                                <a href="<?= site_url('kelas/' . $row['id'] . '/edit') ?>" class="text-sm font-semibold text-turquoise-300 hover:underline">Edit</a>
                                <form action="<?= site_url('kelas/' . $row['id'] . '/hapus') ?>" method="post" onsubmit="return confirm('Hapus kelas ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="text-sm font-semibold text-danger hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach ?>
                <?php if ($rows === []): ?>
                    <tr><td colspan="3" class="py-8 text-center text-sm text-mist/40">Belum ada kelas. Tambahkan data pertama.</td></tr>
                <?php endif ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>