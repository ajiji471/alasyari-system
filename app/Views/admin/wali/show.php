<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="space-y-4">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-xs uppercase tracking-wide text-mist/45">Data induk</p>
            <h1 class="font-display text-2xl font-semibold"><?= esc($wali['nama']) ?></h1>
            <p class="mt-1 text-sm text-mist/55">Username <?= esc($wali['username']) ?> · password awal 123</p>
        </div>
        <a href="<?= site_url('wali') ?>" class="btn-ghost">Kembali</a>
    </div>

    <?= $this->include('_flash') ?>

    <div class="grid gap-4 lg:grid-cols-2">
        <div class="glass p-5">
            <h2 class="font-display text-base font-semibold">Anak tertaut</h2>
            <ul class="mt-3 space-y-2">
                <?php foreach ($anak as $a): ?>
                    <li class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-3 py-2.5">
                        <div>
                            <p class="text-sm font-medium"><?= esc($a['nama']) ?></p>
                            <p class="text-xs text-mist/50">Kelas <?= esc($a['tingkat']) ?> · NIS <?= esc($a['nis']) ?></p>
                        </div>
                        <form method="post" action="<?= site_url('wali/' . $wali['id'] . '/anak/' . $a['id'] . '/lepas') ?>">
                            <?= csrf_field() ?>
                            <button class="text-xs font-semibold text-red-300 hover:underline" type="submit">Lepas</button>
                        </form>
                    </li>
                <?php endforeach ?>
                <?php if ($anak === []): ?><li class="text-sm text-mist/50">Belum ada anak tertaut.</li><?php endif ?>
            </ul>
        </div>

        <div class="glass space-y-3 p-5">
            <h2 class="font-display text-base font-semibold">Tautkan anak</h2>
            <form method="post" action="<?= site_url('wali/' . $wali['id'] . '/anak') ?>" class="space-y-3">
                <?= csrf_field() ?>
                <div>
                    <label class="field-label" for="siswa_id">Pilih siswa</label>
                    <select class="field-input" id="siswa_id" name="siswa_id" required>
                        <option value="">— pilih —</option>
                        <?php foreach ($kandidat as $k): ?>
                            <option value="<?= (int) $k['id'] ?>"><?= esc($k['nama']) ?> · kelas <?= esc($k['tingkat']) ?> · <?= esc($k['nis']) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <button class="btn-primary" type="submit">Tautkan</button>
            </form>

            <form method="post" action="<?= site_url('wali/' . $wali['id'] . '/toggle') ?>" class="pt-3">
                <?= csrf_field() ?>
                <button class="btn-ghost" type="submit"><?= $wali['is_active'] ? 'Nonaktifkan akun wali' : 'Aktifkan akun wali' ?></button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>