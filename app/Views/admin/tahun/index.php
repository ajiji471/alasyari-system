<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="space-y-4">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-xs uppercase tracking-wide text-mist/45">Data induk</p>
            <h1 class="font-display text-2xl font-semibold">Tahun ajaran</h1>
            <p class="mt-1 text-sm text-mist/55">Hanya satu tahun ajaran yang aktif dipakai.</p>
        </div>
        <a href="<?= site_url('tahun-ajaran/kenaikan') ?>" class="btn-ghost">Kenaikan kelas</a>
    </div>

    <?= $this->include('_flash') ?>

    <div class="grid gap-4 lg:grid-cols-[1fr_20rem]">
        <div class="glass overflow-x-auto p-2 sm:p-4">
            <table class="data-table min-w-[460px]">
                <thead><tr><th>Nama</th><th>Semester</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
                <tbody>
                    <?php foreach ($tahun as $t): ?>
                        <tr>
                            <td class="font-medium"><?= esc($t['nama']) ?></td>
                            <td><?= esc(ucfirst($t['semester'])) ?></td>
                            <td><span class="badge <?= $t['aktif'] ? '' : 'badge-D' ?>"><?= $t['aktif'] ? 'Aktif' : 'Arsip' ?></span></td>
                            <td class="text-right">
                                <?php if (! $t['aktif']): ?>
                                    <form method="post" action="<?= site_url('tahun-ajaran/' . $t['id'] . '/aktifkan') ?>" class="inline">
                                        <?= csrf_field() ?>
                                        <button class="text-xs font-semibold text-turquoise-300 hover:underline" type="submit">Aktifkan</button>
                                    </form>
                                <?php endif ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                    <?php if ($tahun === []): ?><tr><td colspan="4" class="text-center text-mist/50">Belum ada tahun ajaran.</td></tr><?php endif ?>
                </tbody>
            </table>
        </div>

        <form method="post" action="<?= site_url('tahun-ajaran') ?>" class="glass space-y-3 p-5">
            <?= csrf_field() ?>
            <h2 class="font-display text-base font-semibold">Tambah tahun ajaran</h2>
            <div>
                <label class="field-label" for="nama">Nama</label>
                <input class="field-input" id="nama" name="nama" required maxlength="30" placeholder="2027/2028" value="<?= esc(old('nama')) ?>">
            </div>
            <div>
                <label class="field-label" for="semester">Semester</label>
                <select class="field-input" id="semester" name="semester">
                    <option value="ganjil">Ganjil</option>
                    <option value="genap" <?= old('semester') === 'genap' ? 'selected' : '' ?>>Genap</option>
                </select>
            </div>
            <button class="btn-primary" type="submit">Tambah</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>