<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="glass mx-auto max-w-lg p-8 text-center">
    <p class="font-display text-5xl font-bold text-turquoise-300">403</p>
    <h1 class="mt-3 font-display text-lg font-semibold">Akses ditolak</h1>
    <p class="mt-2 text-sm text-mist/60"><?= esc($message ?? 'Anda tidak memiliki akses ke halaman ini.') ?></p>
    <a href="<?= site_url('/') ?>" class="btn-primary mt-6">Kembali ke beranda</a>
</div>
<?= $this->endSection() ?>