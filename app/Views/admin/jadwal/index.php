<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php $hariList = ['senin' => 'Senin', 'selasa' => 'Selasa', 'rabu' => 'Rabu', 'kamis' => 'Kamis', 'jumat' => 'Jumat', 'sabtu' => 'Sabtu', 'minggu' => 'Minggu']; ?>
<div class="space-y-4">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-xs uppercase tracking-wide text-mist/45">Data induk</p>
            <h1 class="font-display text-2xl font-semibold">Jadwal mengajar</h1>
            <p class="mt-1 text-sm text-mist/55"><?= esc(count($jadwal)) ?> jadwal tercatat.</p>
        </div>
        <a href="<?= site_url('jadwal/baru') ?>" class="btn-primary">+ Tambah jadwal</a>
    </div>

    <?= $this->include('_flash') ?>

    <form method="get" action="<?= site_url('jadwal') ?>" class="glass grid gap-3 p-4 sm:grid-cols-4">
        <div>
            <label class="field-label" for="hari">Hari</label>
            <select class="field-input" id="hari" name="hari">
                <option value="">Semua</option>
                <?php foreach ($hariList as $key => $label): ?>
                    <option value="<?= $key ?>" <?= $filter['hari'] === $key ? 'selected' : '' ?>><?= $label ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div>
            <label class="field-label" for="guru">Guru</label>
            <select class="field-input" id="guru" name="guru">
                <option value="0">Semua</option>
                <?php foreach ($guru as $g): ?>
                    <option value="<?= (int) $g['id'] ?>" <?= (int) $filter['guru'] === (int) $g['id'] ? 'selected' : '' ?>><?= esc($g['nama']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="flex items-end gap-2"><button class="btn-primary" type="submit">Terapkan</button><a class="btn-ghost" href="<?= site_url('jadwal') ?>">Reset</a></div>
    </form>

    <div class="glass overflow-x-auto p-2 sm:p-4">
        <table class="data-table min-w-[680px]">
            <thead><tr><th>Hari</th><th>Jam</th><th>Guru</th><th>Pelajaran</th><th>Kelas</th><th class="text-right">Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($jadwal as $j): ?>
                    <tr>
                        <td><?= esc($hariList[$j['hari']] ?? $j['hari']) ?></td>
                        <td><?= esc(substr($j['jam_mulai'], 0, 5)) ?>–<?= esc(substr($j['jam_selesai'], 0, 5)) ?></td>
                        <td><?= esc($j['guru']) ?></td>
                        <td><?= esc($j['pelajaran']) ?></td>
                        <td><?= esc($j['tingkat']) ?></td>
                        <td class="text-right"><a class="text-xs font-semibold text-turquoise-300 hover:underline" href="<?= site_url('jadwal/' . $j['id'] . '/edit') ?>">Ubah</a></td>
                    </tr>
                <?php endforeach ?>
                <?php if ($jadwal === []): ?><tr><td colspan="6" class="text-center text-mist/50">Belum ada jadwal.</td></tr><?php endif ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>