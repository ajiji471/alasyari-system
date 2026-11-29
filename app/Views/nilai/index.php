<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="glass p-5 sm:p-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-xs uppercase tracking-wide text-mist/40">Transaksi</p>
            <h1 class="font-display text-xl font-semibold">Nilai</h1>
        </div>
        <a href="<?= site_url('nilai/baru') ?>" class="btn-primary">+ Tambah nilai</a>
    </div>
    <?= $this->include('_flash') ?>

    <div class="mt-5 overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr><th>Tanggal</th><th>Siswa</th><th>Kelas</th><th>Mapel</th><th>Nilai</th><th>Status</th><th class="w-28">Aksi</th></tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td class="text-mist/70"><?= esc($row['tanggal']) ?></td>
                        <td class="font-medium"><?= esc($row['nama_siswa']) ?></td>
                        <td><span class="badge"><?= esc($row['nama_kelas']) ?></span></td>
                        <td><?= esc($row['nama_mapel']) ?></td>
                        <td class="font-display font-semibold text-turquoise-200"><?= esc($row['nilai']) ?></td>
                        <td><span class="badge badge-<?= esc($row['status']) ?>"><?= esc($row['status']) ?></span></td>
                        <td>
                            <div class="flex items-center gap-3">
                                <a href="<?= site_url('nilai/' . $row['id'] . '/edit') ?>" class="text-sm font-semibold text-turquoise-300 hover:underline">Edit</a>
                                <form action="<?= site_url('nilai/' . $row['id'] . '/hapus') ?>" method="post" onsubmit="return confirm('Hapus nilai ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="text-sm font-semibold text-danger hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach ?>
                <?php if ($rows === []): ?>
                    <tr><td colspan="7" class="py-8 text-center text-sm text-mist/40">Belum ada nilai tercatat.</td></tr>
                <?php endif ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>