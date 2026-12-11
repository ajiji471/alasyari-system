<?php
$role      = session()->get('role');
$nama      = session()->get('nama');
$seg       = service('request')->getUri()->getSegment(1) ?: 'dashboard';
$roleMap   = ['admin' => 'Administrator', 'guru' => 'Guru', 'wali' => 'Wali Murid', 'murid' => 'Murid'];
$roleLabel = $roleMap[$role] ?? ucfirst((string) $role);
$today     = date('l, j F Y');
$nav       = [['seg' => 'dashboard', 'href' => '/', 'label' => 'Dashboard', 'icon' => 'space_dashboard']];
if ($role === 'admin') {
    $nav[] = ['seg' => 'qr-absensi', 'href' => 'qr-absensi', 'label' => 'QR Absensi', 'icon' => 'qr_code_2'];
    $nav[] = ['seg' => 'absensi-guru', 'href' => 'absensi-guru', 'label' => 'Riwayat absensi', 'icon' => 'history'];
    $nav[] = ['seg' => 'agenda', 'href' => 'agenda', 'label' => 'Agenda kelas', 'icon' => 'event_available'];
    $nav[] = ['seg' => 'nilai', 'href' => 'nilai/rekap', 'label' => 'Nilai harian', 'icon' => 'grading'];
    $nav[] = ['seg' => 'users', 'href' => 'users', 'label' => 'Pengguna', 'icon' => 'group'];
    $nav[] = ['seg' => 'guru', 'href' => 'guru', 'label' => 'Guru', 'icon' => 'badge'];
    $nav[] = ['seg' => 'siswa', 'href' => 'siswa', 'label' => 'Siswa', 'icon' => 'school'];
    $nav[] = ['seg' => 'wali', 'href' => 'wali', 'label' => 'Wali', 'icon' => 'family_restroom'];
    $nav[] = ['seg' => 'kelas', 'href' => 'kelas', 'label' => 'Kelas', 'icon' => 'meeting_room'];
    $nav[] = ['seg' => 'pelajaran', 'href' => 'pelajaran', 'label' => 'Pelajaran', 'icon' => 'menu_book'];
    $nav[] = ['seg' => 'jadwal', 'href' => 'jadwal', 'label' => 'Jadwal', 'icon' => 'calendar_month'];
    $nav[] = ['seg' => 'tahun-ajaran', 'href' => 'tahun-ajaran', 'label' => 'Tahun ajaran', 'icon' => 'event_note'];
    $nav[] = ['seg' => 'pengaturan', 'href' => 'pengaturan', 'label' => 'Pengaturan', 'icon' => 'settings'];
} elseif ($role === 'guru') {
    $nav[] = ['seg' => 'agenda', 'href' => 'agenda', 'label' => 'Agenda kelas', 'icon' => 'event_available'];
    $nav[] = ['seg' => 'nilai', 'href' => 'nilai/rekap', 'label' => 'Nilai harian', 'icon' => 'grading'];
    $nav[] = ['seg' => 'scan-absensi', 'href' => 'scan-absensi', 'label' => 'Scan absensi', 'icon' => 'qr_code_scanner'];
    $nav[] = ['seg' => 'absensi-guru', 'href' => 'absensi-guru', 'label' => 'Riwayat absensi', 'icon' => 'history'];
}
$initial = strtoupper(substr((string) session()->get('username'), 0, 1));
?>
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Al-Asyari System') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,600;12..96,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..24,400,0,0&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/app.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/lib/aos.css') ?>">
</head>
<body class="bg-surface font-sans text-ink">
<div class="lg:grid lg:min-h-screen lg:grid-cols-[18rem_1fr]">
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 hidden w-[18rem] lg:sticky lg:top-0 lg:block lg:h-screen">
        <div class="flex h-full flex-col overflow-hidden bg-panel text-mist">
            <a href="<?= site_url('/') ?>" class="flex items-center gap-3 px-6 pt-6">
                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-turquoise-300 to-turquoise-600 font-display text-xl font-bold text-surface">A</span>
                <span>
                    <span class="block font-display text-lg font-semibold leading-none">Al-Asyari</span>
                    <span class="mt-1 block text-xs text-mist/60">MTs Al-Asy'ari</span>
                </span>
            </a>

            <div class="mx-4 mt-6 rounded-2xl border border-white/10 bg-white/5 px-4 py-3">
                <p class="text-xs text-mist/55">Ruang kerja</p>
                <p class="mt-0.5 text-sm font-semibold text-turquoise-300"><?= esc($roleLabel) ?></p>
                <p class="text-xs text-mist/50">Sistem informasi madrasah</p>
            </div>

            <nav class="mt-6 min-h-0 flex-1 space-y-1 overflow-y-auto px-3 pb-2" aria-label="Navigasi utama">
                <?php foreach ($nav as $item): ?>
                    <?php $active = $seg === $item['seg']; ?>
                    <a href="<?= site_url($item['href']) ?>"
                       class="animate-nav-item flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium <?= $active ? 'bg-turquoise-500/15 text-turquoise-200' : 'text-mist/75 hover:bg-white/10 hover:text-mist' ?>">
                        <span class="material-symbols-rounded text-[20px] leading-none <?= $active ? 'text-turquoise-300' : 'text-mist/45' ?>" aria-hidden="true"><?= esc($item['icon']) ?></span>
                        <?= esc($item['label']) ?>
                    </a>
                <?php endforeach ?>
            </nav>

            <div class="border-t border-white/10 p-4">
                <div class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/5 px-3 py-2.5">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-turquoise-500/20 font-display text-sm font-semibold text-turquoise-200"><?= esc($initial) ?></span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold"><?= esc(session()->get('username')) ?></p>
                        <p class="text-xs text-mist/50"><?= esc($roleLabel) ?></p>
                    </div>
                    <form action="<?= site_url('logout') ?>" method="post">
                        <?= csrf_field() ?>
                        <button type="submit" class="rounded-lg px-2 py-1 text-xs font-semibold text-turquoise-300 transition hover:bg-white/10" aria-label="Keluar dari akun">Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    <div class="flex min-h-screen flex-col">
        <header class="sticky top-0 z-30 border-b border-white/10 bg-surface/95 backdrop-blur">
            <div class="flex items-center gap-3 px-4 py-3 sm:px-6 lg:px-8">
                <button type="button" id="menu-toggle"
                        class="glass-input grid h-11 w-11 place-items-center rounded-xl text-turquoise-300 transition hover:bg-white/10 lg:hidden"
                        aria-label="Buka menu navigasi" aria-expanded="false">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
                <div class="min-w-0 flex-1">
                    <p class="text-xs text-ink/50"><?= esc($today) ?></p>
                    <p class="truncate font-display text-base font-semibold"><?= esc(session()->get('nama')) ?> · <?= esc($roleLabel) ?></p>
                </div>
                <div class="glass-input hidden items-center gap-2 rounded-full px-3 py-1.5 sm:flex">
                    <span class="h-2 w-2 rounded-full bg-turquoise-500"></span>
                    <span class="text-xs font-medium text-ink/70"><?= esc(session()->get('username')) ?></span>
                </div>
            </div>
        </header>

        <main class="mx-auto w-full max-w-6xl flex-1 px-3.5 py-5 sm:px-6 sm:py-8 lg:px-8" data-aos="fade-up" data-aos-offset="0">
            <?= $this->renderSection('content') ?>
        </main>

        <footer class="border-t border-white/10 px-4 py-4 text-xs text-ink/45 sm:px-6 lg:px-8">
            Al-Asyari System · MTs Al-Asy'ari
        </footer>
    </div>
</div>
<script src="<?= base_url('assets/lib/aos.js') ?>"></script>
<script>
    const btn = document.getElementById('menu-toggle');
    const sidebar = document.getElementById('sidebar');
    if (btn && sidebar) {
        btn.addEventListener('click', () => {
            const open = !sidebar.classList.contains('hidden');
            sidebar.classList.toggle('hidden', open);
            sidebar.classList.toggle('block', !open);
            btn.setAttribute('aria-expanded', String(!open));
            if (!open) {
                sidebar.classList.remove('animate-sidebar-in');
                // restart the entrance animation on every open
                void sidebar.offsetWidth;
                sidebar.classList.add('animate-sidebar-in');
            }
        });
    }

    if (window.AOS) {
        AOS.init({ once: true, duration: 400, offset: 40 });
    }
</script>
</body>
</html>