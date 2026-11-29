<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php
$numeric = ['poin_siswa_hadir','poin_siswa_bertanya','poin_siswa_maju','poin_siswa_tugas','poin_siswa_tidur','poin_siswa_main_hp','poin_siswa_tidak_menulis','poin_siswa_sulit_diatur','poin_siswa_bolos','poin_guru_hadir','poin_guru_peduli','maks_poin_peduli_per_agenda','nilai_min','nilai_max','ambang_bakat_min_nilai','ambang_bakat_min_pertemuan','bakat_persentil_atas','bakat_persentil_bawah','semester_aktif','menit_per_jp','polling_detik','pembiasaan_batas_mundur_hari'];
?>
<div class="space-y-4">
    <div>
        <p class="text-xs uppercase tracking-wide text-mist/45">Data induk</p>
        <h1 class="font-display text-2xl font-semibold">Pengaturan</h1>
        <p class="mt-1 text-sm text-mist/55">Nilai poin, identitas madrasah, dan aturan operasional.</p>
    </div>

    <?= $this->include('_flash') ?>

    <form method="post" action="<?= site_url('pengaturan') ?>" class="space-y-4">
        <?= csrf_field() ?>
        <?php foreach ($groups as $judul => $fields): ?>
            <div class="glass p-5">
                <h2 class="font-display text-base font-semibold"><?= esc($judul) ?></h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <?php foreach ($fields as $f): ?>
                        <div class="<?= $f['key'] === 'alamat_madrasah' || $f['key'] === 'kontak_madrasah' ? 'sm:col-span-2' : '' ?>">
                            <label class="field-label" for="s_<?= esc($f['key']) ?>"><?= esc($f['label']) ?></label>
                            <input class="field-input" id="s_<?= esc($f['key']) ?>" name="setting[<?= esc($f['key']) ?>]"
                                   type="<?= in_array($f['key'], $numeric, true) ? 'number' : 'text' ?>"
                                   value="<?= esc($f['value']) ?>">
                        </div>
                    <?php endforeach ?>
                </div>
            </div>
        <?php endforeach ?>
        <button class="btn-primary" type="submit">Simpan pengaturan</button>
    </form>
</div>
<?= $this->endSection() ?>