<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php $peran = ['admin' => 'Administrator', 'guru' => 'Guru', 'wali' => 'Wali', 'murid' => 'Murid']; ?>
<div class="space-y-4">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-xs uppercase tracking-wide text-mist/45">Data induk</p>
            <h1 class="font-display text-2xl font-semibold">Pengguna</h1>
            <p class="mt-1 text-sm text-mist/55"><?= esc($total) ?> akun terdaftar.</p>
        </div>
        <a href="<?= site_url('users/baru') ?>" class="btn-primary">+ Admin baru</a>
    </div>

    <?= $this->include('_flash') ?>

    <form method="get" action="<?= site_url('users') ?>" class="glass grid gap-3 p-4 sm:grid-cols-4">
        <div>
            <label class="field-label" for="q">Cari</label>
            <input class="field-input" id="q" name="q" value="<?= esc($filter['q']) ?>" placeholder="Username atau nama">
        </div>
        <div>
            <label class="field-label" for="role">Peran</label>
            <select class="field-input" id="role" name="role">
                <option value="">Semua</option>
                <?php foreach ($peran as $key => $label): ?>
                    <option value="<?= $key ?>" <?= $filter['role'] === $key ? 'selected' : '' ?>><?= $label ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div>
            <label class="field-label" for="status">Status</label>
            <select class="field-input" id="status" name="status">
                <option value="">Semua</option>
                <option value="aktif" <?= $filter['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="nonaktif" <?= $filter['status'] === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </div>
        <div class="flex items-end gap-2">
            <button class="btn-primary" type="submit">Terapkan</button>
            <a class="btn-ghost" href="<?= site_url('users') ?>">Reset</a>
        </div>
    </form>

    <div class="glass overflow-x-auto p-2 sm:p-4">
        <table class="data-table min-w-[720px]">
            <thead>
                <tr><th>Pengguna</th><th>Nama</th><th>Peran</th><th>Status</th><th>Login terakhir</th><th class="text-right">Aksi</th></tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td class="font-medium"><?= esc($u['username']) ?><?= $u['is_super_admin'] ? ' <span class="badge">utama</span>' : '' ?></td>
                        <td><?= esc($u['profil'] ?? '—') ?></td>
                        <td><?= esc($peran[$u['role']] ?? $u['role']) ?></td>
                        <td>
                            <span class="badge <?= $u['is_active'] ? '' : 'badge-E' ?>"><?= $u['is_active'] ? 'Aktif' : 'Nonaktif' ?></span>
                        </td>
                        <td class="text-xs text-mist/55"><?= esc($u['last_login_at'] ?? 'Belum pernah') ?></td>
                        <td class="text-right">
                            <a class="text-xs font-semibold text-turquoise-300 hover:underline" href="<?= site_url('users/' . $u['id'] . '/edit') ?>">Ubah</a>
                        </td>
                    </tr>
                <?php endforeach ?>
                <?php if ($users === []): ?>
                    <tr><td colspan="6" class="text-center text-mist/50">Tidak ada data.</td></tr>
                <?php endif ?>
            </tbody>
        </table>
    </div>

    <?php if ($pages > 1): ?>
        <div class="flex items-center justify-between text-sm text-mist/60">
            <span>Halaman <?= esc($page) ?> dari <?= esc($pages) ?></span>
            <div class="flex gap-2">
                <?php if ($page > 1): ?>
                    <a class="btn-ghost" href="<?= site_url('users?' . http_build_query(array_merge($filter, ['page' => $page - 1]))) ?>">Sebelumnya</a>
                <?php endif ?>
                <?php if ($page < $pages): ?>
                    <a class="btn-ghost" href="<?= site_url('users?' . http_build_query(array_merge($filter, ['page' => $page + 1]))) ?>">Berikutnya</a>
                <?php endif ?>
            </div>
        </div>
    <?php endif ?>
</div>
<?= $this->endSection() ?>