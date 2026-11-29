<?php
$statusLabel = ['hadir' => 'Hadir', 'alpa' => 'Alpa', 'izin' => 'Izin', 'sakit' => 'Sakit', 'bolos' => 'Bolos'];
$statusBadge = ['hadir' => 'badge-hadir', 'alpa' => 'badge-E', 'izin' => 'badge-D', 'sakit' => 'badge-C', 'bolos' => 'badge-E'];
?>
<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="space-y-4">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <a href="<?= site_url('agenda') ?>" class="text-xs font-semibold text-turquoise-300 hover:underline">&larr; Agenda kelas</a>
            <h1 class="mt-1 font-display text-2xl font-semibold">Kelas <?= esc($agenda['tingkat']) ?> · <?= esc($agenda['pelajaran']) ?></h1>
            <p class="mt-1 text-sm text-mist/55">
                <?= esc(date('d/m/Y', strtotime($agenda['tanggal']))) ?> · <?= esc(substr((string) $agenda['jam_mulai'], 0, 5)) ?> · <?= esc($agenda['guru']) ?>
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <?php if ($guruHadir): ?><span class="badge badge-hadir">Poin mengajar tercatat</span><?php endif ?>
            <?php if ($owner): ?><span class="badge">Poin kepedulian <?= esc($peduliDipakai) ?>/<?= esc($peduliMaks) ?></span><?php endif ?>
        </div>
    </div>

    <?= $this->include('_flash') ?>

    <div class="glass space-y-2 p-5">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-mist/55">Materi hari ini</p>
            <p class="mt-1 whitespace-pre-line text-sm text-mist/85"><?= esc((string) $agenda['materi_hari_ini']) ?></p>
        </div>
        <?php if (trim((string) $agenda['materi_selanjutnya']) !== ''): ?>
            <div class="border-t border-white/5 pt-2">
                <p class="text-xs font-semibold uppercase tracking-wide text-mist/55">Materi berikutnya</p>
                <p class="mt-1 whitespace-pre-line text-sm text-mist/70"><?= esc((string) $agenda['materi_selanjutnya']) ?></p>
            </div>
        <?php endif ?>
    </div>

    <div class="grid grid-cols-2 gap-3 sm:grid-cols-5">
        <?php foreach ($statusLabel as $key => $label): ?>
            <div class="glass px-4 py-3">
                <p class="text-xs text-mist/50"><?= esc($label) ?></p>
                <p class="font-display text-2xl font-semibold"><?= esc($summary[$key]) ?></p>
            </div>
        <?php endforeach ?>
    </div>

    <?php if ($owner): ?>
        <details class="glass p-4">
            <summary class="cursor-pointer text-sm font-semibold text-turquoise-300">Ubah materi agenda</summary>
            <form method="post" action="<?= site_url('agenda/' . $agenda['id']) ?>" class="mt-3 space-y-3">
                <?= csrf_field() ?>
                <div>
                    <label class="field-label" for="materi_hari_ini">Materi hari ini</label>
                    <textarea class="field-input min-h-[4rem]" id="materi_hari_ini" name="materi_hari_ini"><?= esc((string) $agenda['materi_hari_ini']) ?></textarea>
                </div>
                <div>
                    <label class="field-label" for="materi_selanjutnya">Materi berikutnya</label>
                    <textarea class="field-input min-h-[3rem]" id="materi_selanjutnya" name="materi_selanjutnya"><?= esc((string) $agenda['materi_selanjutnya']) ?></textarea>
                </div>
                <button type="submit" class="btn-primary">Simpan materi</button>
            </form>
        </details>
    <?php endif ?>

    <div class="glass space-y-3 p-2 sm:p-4">
        <div class="flex items-center justify-between px-2">
            <h2 class="font-display text-lg font-semibold">Absensi siswa</h2>
            <?php if ($owner): ?><p class="text-xs text-mist/45">Pilih status, lalu simpan di bawah.</p><?php endif ?>
        </div>

        <?php if ($owner): ?>
            <form id="absensi-form" method="post" action="<?= site_url('agenda/' . $agenda['id'] . '/absensi') ?>">
                <?= csrf_field() ?>
            </form>
        <?php endif ?>

        <div class="overflow-x-auto">
            <table class="data-table min-w-[720px]">
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Status</th>
                        <?php if ($owner): ?><th class="text-right">Beri poin</th><?php endif ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($siswa as $s): ?>
                        <?php $status = $absensi[$s['id']] ?? 'hadir'; ?>
                        <tr>
                            <td class="font-medium"><?= esc($s['nama']) ?><span class="ml-2 text-xs text-mist/40"><?= esc($s['nis']) ?></span></td>
                            <td>
                                <?php if ($owner): ?>
                                    <select class="field-input py-1.5" form="absensi-form" name="status[<?= esc($s['id']) ?>]" aria-label="Status <?= esc($s['nama']) ?>">
                                        <?php foreach ($statusLabel as $key => $label): ?>
                                            <option value="<?= esc($key) ?>" <?= $status === $key ? 'selected' : '' ?>><?= esc($label) ?></option>
                                        <?php endforeach ?>
                                    </select>
                                <?php else: ?>
                                    <span class="badge <?= esc($statusBadge[$status] ?? '') ?>"><?= esc($statusLabel[$status] ?? $status) ?></span>
                                <?php endif ?>
                            </td>
                            <?php if ($owner): ?>
                                <td>
                                    <div class="flex flex-wrap justify-end gap-1.5">
                                        <?php foreach ($manual as $jenis => $opt): ?>
                                            <form method="post" action="<?= site_url('agenda/' . $agenda['id'] . '/poin') ?>">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="siswa_id" value="<?= esc($s['id']) ?>">
                                                <button type="submit" name="jenis" value="<?= esc($jenis) ?>"
                                                        class="rounded-lg border border-white/10 px-2 py-1 text-[11px] font-semibold text-mist/75 transition hover:border-turquoise-400/40 hover:text-turquoise-200"
                                                        aria-label="<?= esc($opt['label'] . ' untuk ' . $s['nama']) ?>">
                                                    <?= esc($opt['label']) ?> <?= $opt['nilai'] > 0 ? '+' : '' ?><?= esc($opt['nilai']) ?>
                                                </button>
                                            </form>
                                        <?php endforeach ?>
                                    </div>
                                </td>
                            <?php endif ?>
                        </tr>
                    <?php endforeach ?>
                    <?php if ($siswa === []): ?>
                        <tr><td colspan="<?= $owner ? 3 : 2 ?>" class="text-center text-mist/50">Belum ada siswa aktif di kelas ini.</td></tr>
                    <?php endif ?>
                </tbody>
            </table>
        </div>

        <?php if ($owner && $siswa !== []): ?>
            <div class="px-2 pb-2">
                <button type="submit" form="absensi-form" class="btn-primary">Simpan absensi</button>
            </div>
        <?php endif ?>
    </div>

    <div class="glass space-y-3 p-2 sm:p-4">
        <div class="flex flex-wrap items-center justify-between gap-2 px-2">
            <h2 class="font-display text-lg font-semibold">Nilai harian</h2>
            <div class="flex flex-wrap items-center gap-3 text-xs text-mist/50">
                <?php if ($nilaiRata !== null): ?>
                    <span>Rata-rata pertemuan <span class="font-semibold text-turquoise-200"><?= number_format($nilaiRata, 2, ',', '.') ?></span></span>
                <?php endif ?>
                <a href="<?= site_url('nilai/rekap') ?>" class="font-semibold text-turquoise-300 hover:underline">Rekap nilai</a>
            </div>
        </div>
        <p class="px-2 text-xs text-mist/45">Rentang nilai <?= esc(rtrim(rtrim(number_format($nilaiMin, 2, ',', ''), '0'), ',')) ?>–<?= esc(rtrim(rtrim(number_format($nilaiMax, 2, ',', ''), '0'), ',')) ?>. Kosongkan bila tidak ada penilaian.</p>

        <?php if ($owner): ?>
            <form id="nilai-form" method="post" action="<?= site_url('agenda/' . $agenda['id'] . '/nilai') ?>">
                <?= csrf_field() ?>
            </form>
        <?php endif ?>

        <div class="overflow-x-auto">
            <table class="data-table min-w-[560px]">
                <thead>
                    <tr><th>Siswa</th><th>Nilai</th><th>Catatan</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($siswa as $s): ?>
                        <?php $n = $nilai[$s['id']] ?? null; ?>
                        <tr>
                            <td class="font-medium">
                                <?php if ($isAdmin): ?>
                                    <a href="<?= site_url('nilai/siswa/' . $s['id']) ?>" class="text-turquoise-300 hover:underline"><?= esc($s['nama']) ?></a>
                                <?php else: ?>
                                    <?= esc($s['nama']) ?>
                                <?php endif ?>
                                <span class="ml-2 text-xs text-mist/40"><?= esc($s['nis']) ?></span>
                            </td>
                            <td>
                                <?php if ($owner): ?>
                                    <input class="field-input w-24 py-1.5" type="number" step="0.01" inputmode="decimal"
                                           min="<?= esc(rtrim(rtrim(number_format($nilaiMin, 2, '.', ''), '0'), '.')) ?>"
                                           max="<?= esc(rtrim(rtrim(number_format($nilaiMax, 2, '.', ''), '0'), '.')) ?>"
                                           form="nilai-form" name="nilai[<?= esc($s['id']) ?>]" value="<?= esc($n === null ? '' : (string) $n['nilai']) ?>"
                                           aria-label="Nilai <?= esc($s['nama']) ?>" placeholder="—">
                                <?php else: ?>
                                    <?= $n === null ? '<span class="text-mist/40">—</span>' : '<span class="font-semibold">' . esc(number_format((float) $n['nilai'], 2, ',', '.')) . '</span>' ?>
                                <?php endif ?>
                            </td>
                            <td>
                                <?php if ($owner): ?>
                                    <input class="field-input py-1.5" type="text" maxlength="255" form="nilai-form"
                                           name="catatan[<?= esc($s['id']) ?>]" value="<?= esc((string) ($n['catatan'] ?? '')) ?>"
                                           aria-label="Catatan nilai <?= esc($s['nama']) ?>" placeholder="Opsional">
                                <?php else: ?>
                                    <span class="text-sm text-mist/70"><?= esc((string) ($n['catatan'] ?? '')) ?: '<span class="text-mist/40">—</span>' ?></span>
                                <?php endif ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                    <?php if ($siswa === []): ?>
                        <tr><td colspan="3" class="text-center text-mist/50">Belum ada siswa aktif di kelas ini.</td></tr>
                    <?php endif ?>
                </tbody>
            </table>
        </div>

        <?php if ($owner && $siswa !== []): ?>
            <div class="px-2 pb-2">
                <button type="submit" form="nilai-form" class="btn-primary">Simpan nilai</button>
            </div>
        <?php endif ?>
    </div>

    <div class="glass overflow-x-auto p-2 sm:p-4">
        <h2 class="px-2 pt-1 font-display text-lg font-semibold">Riwayat poin pertemuan</h2>
        <table class="data-table mt-2 min-w-[560px]">
            <thead>
                <tr><th>Waktu</th><th>Nama</th><th>Kategori</th><th class="text-right">Nilai</th><th>Status</th><th class="text-right">Aksi</th></tr>
            </thead>
            <tbody>
                <?php foreach ($points as $p): ?>
                    <?php
                    $bisaBatal = (int) $p['dibatalkan'] === 0
                        && ($isAdmin || (int) $p['created_by'] === (int) session()->get('user_id'));
                    ?>
                    <tr>
                        <td class="whitespace-nowrap text-xs text-mist/60"><?= esc(date('H:i', strtotime($p['created_at']))) ?></td>
                        <td class="font-medium"><?= esc($p['nama_target']) ?></td>
                        <td><?= esc($p['label']) ?></td>
                        <td class="text-right font-semibold <?= (int) $p['nilai'] >= 0 ? 'text-turquoise-200' : 'text-red-300' ?>">
                            <?= (int) $p['nilai'] > 0 ? '+' : '' ?><?= esc($p['nilai']) ?>
                        </td>
                        <td>
                            <?php if ((int) $p['dibatalkan'] === 1): ?>
                                <span class="badge badge-E">Dibatalkan</span>
                                <?php if (trim((string) $p['alasan_batal']) !== ''): ?>
                                    <span class="block text-[11px] text-mist/40"><?= esc((string) $p['alasan_batal']) ?></span>
                                <?php endif ?>
                            <?php else: ?>
                                <span class="badge badge-hadir">Aktif</span>
                            <?php endif ?>
                        </td>
                        <td class="text-right">
                            <?php if ($bisaBatal): ?>
                                <form method="post" action="<?= site_url('poin/' . $p['id'] . '/batal') ?>" onsubmit="return confirm('Batalkan poin ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="text-xs font-semibold text-red-300 hover:underline">Batalkan</button>
                                </form>
                            <?php endif ?>
                        </td>
                    </tr>
                <?php endforeach ?>
                <?php if ($points === []): ?>
                    <tr><td colspan="6" class="text-center text-mist/50">Belum ada poin pada pertemuan ini.</td></tr>
                <?php endif ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>