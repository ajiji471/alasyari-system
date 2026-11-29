<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="space-y-4">
    <div>
        <p class="text-xs uppercase tracking-wide text-mist/45">Absensi harian</p>
        <h1 class="font-display text-2xl font-semibold">Riwayat Absensi Guru</h1>
        <p class="mt-1 text-sm text-mist/55"><?= $isAdmin ? 'Catatan kehadiran seluruh guru.' : 'Catatan kehadiran Anda.' ?></p>
    </div>

    <?= $this->include('_flash') ?>

    <?php if ($isAdmin): ?>
        <form method="get" action="<?= site_url('absensi-guru') ?>" class="glass flex flex-wrap items-end gap-3 p-4">
            <div>
                <label class="field-label" for="tanggal">Tanggal</label>
                <input class="field-input" id="tanggal" name="tanggal" type="date" value="<?= esc($filter['tanggal']) ?>">
            </div>
            <div>
                <label class="field-label" for="guru_id">Guru</label>
                <select class="field-input" id="guru_id" name="guru_id">
                    <option value="">Semua guru</option>
                    <?php foreach ($guru as $g): ?>
                        <option value="<?= esc($g['id']) ?>" <?= (int) $filter['guru_id'] === (int) $g['id'] ? 'selected' : '' ?>><?= esc($g['nama']) ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <button type="submit" class="btn-primary">Tampilkan</button>
            <?php if ($filter['tanggal'] !== '' || $filter['guru_id'] > 0): ?>
                <a href="<?= site_url('absensi-guru') ?>" class="btn-ghost">Reset</a>
            <?php endif ?>
        </form>
    <?php endif ?>

    <div class="glass overflow-x-auto p-2 sm:p-4">
        <table class="data-table min-w-[420px]">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <?php if ($isAdmin): ?><th>Guru</th><?php endif ?>
                    <th class="text-right">Jam hadir</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= esc(date('d/m/Y', strtotime($row['tanggal']))) ?></td>
                        <?php if ($isAdmin): ?><td class="font-medium"><?= esc($row['guru']) ?></td><?php endif ?>
                        <td class="text-right"><?= esc(substr((string) $row['jam_scan'], 0, 5)) ?></td>
                    </tr>
                <?php endforeach ?>
                <?php if ($rows === []): ?>
                    <tr><td colspan="<?= $isAdmin ? 3 : 2 ?>" class="text-center text-mist/50">Belum ada catatan absensi.</td></tr>
                <?php endif ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>