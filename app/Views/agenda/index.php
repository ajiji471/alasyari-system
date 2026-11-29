<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="space-y-4">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-xs uppercase tracking-wide text-mist/45">Kegiatan belajar</p>
            <h1 class="font-display text-2xl font-semibold">Agenda kelas</h1>
            <p class="mt-1 text-sm text-mist/55">Pertemuan, absensi siswa, dan poin dalam satu tempat.</p>
        </div>
        <?php if (session()->get('role') === 'guru'): ?>
            <a href="<?= site_url('agenda/baru') ?>" class="btn-primary">+ Agenda baru</a>
        <?php endif ?>
    </div>

    <?= $this->include('_flash') ?>

    <form method="get" action="<?= site_url('agenda') ?>" class="glass flex flex-wrap items-end gap-3 p-4">
        <div>
            <label class="field-label" for="tanggal">Tanggal</label>
            <input class="field-input" id="tanggal" name="tanggal" type="date" value="<?= esc($filter['tanggal']) ?>">
        </div>
        <div>
            <label class="field-label" for="kelas_id">Kelas</label>
            <select class="field-input" id="kelas_id" name="kelas_id">
                <option value="">Semua kelas</option>
                <?php foreach ($kelas as $k): ?>
                    <option value="<?= esc($k['id']) ?>" <?= (int) $filter['kelas_id'] === (int) $k['id'] ? 'selected' : '' ?>>Kelas <?= esc($k['tingkat']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <?php if ($isAdmin): ?>
            <div>
                <label class="field-label" for="guru_id">Guru</label>
                <select class="field-input" id="guru_id" name="guru_id">
                    <option value="">Semua guru</option>
                    <?php foreach ($guru as $g): ?>
                        <option value="<?= esc($g['id']) ?>" <?= (int) $filter['guru_id'] === (int) $g['id'] ? 'selected' : '' ?>><?= esc($g['nama']) ?></option>
                    <?php endforeach ?>
                </select>
            </div>
        <?php endif ?>
        <button type="submit" class="btn-primary">Tampilkan</button>
        <a href="<?= site_url('agenda') ?>" class="btn-ghost">Hari ini</a>
    </form>

    <div class="glass overflow-x-auto p-2 sm:p-4">
        <table class="data-table min-w-[760px]">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Kelas</th>
                    <th>Pelajaran</th>
                    <?php if ($isAdmin): ?><th>Guru</th><?php endif ?>
                    <th>Materi</th>
                    <th>Kehadiran</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <?php $c = $counts[$row['id']] ?? []; ?>
                    <tr>
                        <td class="whitespace-nowrap">
                            <span class="block font-medium"><?= esc(date('d/m/Y', strtotime($row['tanggal']))) ?></span>
                            <span class="text-xs text-mist/50"><?= esc(substr((string) $row['jam_mulai'], 0, 5)) ?></span>
                        </td>
                        <td>Kelas <?= esc($row['tingkat']) ?></td>
                        <td class="font-medium"><?= esc($row['pelajaran']) ?></td>
                        <?php if ($isAdmin): ?><td><?= esc($row['guru']) ?></td><?php endif ?>
                        <td class="max-w-[16rem]"><p class="line-clamp-2 text-mist/70"><?= esc((string) $row['materi_hari_ini']) ?></p></td>
                        <td>
                            <?php if ($c === []): ?>
                                <span class="text-xs text-mist/40">Belum diabsen</span>
                            <?php else: ?>
                                <span class="badge badge-hadir">H <?= esc($c['hadir'] ?? 0) ?></span>
                                <span class="badge badge-E">B <?= esc($c['bolos'] ?? 0) ?></span>
                                <span class="badge badge-C">A <?= esc($c['alpa'] ?? 0) ?></span>
                            <?php endif ?>
                        </td>
                        <td class="text-right">
                            <a class="text-xs font-semibold text-turquoise-300 hover:underline" href="<?= site_url('agenda/' . $row['id']) ?>">Buka</a>
                        </td>
                    </tr>
                <?php endforeach ?>
                <?php if ($rows === []): ?>
                    <tr><td colspan="<?= $isAdmin ? 7 : 6 ?>" class="text-center text-mist/50">Belum ada agenda pada filter ini.</td></tr>
                <?php endif ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>