<?php $errors = session()->getFlashdata('errors'); ?>
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk · Al-Asyari System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,600;12..96,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/app.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/lib/aos.css') ?>">
</head>
<body class="flex min-h-screen items-center justify-center bg-surface px-4 font-sans text-ink">
    <div class="w-full max-w-sm" data-aos="fade-up" data-aos-duration="500">
        <div class="mb-8 flex items-center gap-3">
            <span class="grid h-12 w-12 place-items-center rounded-2xl bg-gradient-to-br from-turquoise-300 to-turquoise-600 font-display text-xl font-bold text-surface">A</span>
            <div>
                <p class="font-display text-xl font-semibold leading-none">Al-Asyari System</p>
                <p class="mt-1 text-xs text-mist/50">MTs Al-Asy'ari</p>
            </div>
        </div>

        <div class="glass p-6">
            <h1 class="font-display text-lg font-semibold">Masuk</h1>
            <p class="mt-1 text-xs text-mist/50">Gunakan akun madrasah Anda.</p>

            <?php if ($errors): ?>
                <div class="mt-4 rounded-xl border border-danger/40 bg-danger/10 px-3 py-2.5 text-sm text-red-200">
                    <ul class="list-inside list-disc space-y-1">
                        <?php foreach ($errors as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach ?>
                    </ul>
                </div>
            <?php endif ?>

            <form action="<?= site_url('login') ?>" method="post" class="mt-5 space-y-4">
                <?= csrf_field() ?>
                <div>
                    <label for="username" class="field-label">Username</label>
                    <input type="text" id="username" name="username" value="<?= esc(old('username')) ?>" class="field-input" required autofocus>
                </div>
                <div>
                    <label for="password" class="field-label">Password</label>
                    <div class="relative">
                        <input type="password" id="password" name="password" class="field-input pr-12" required>
                        <button type="button" id="toggle-password"
                                class="absolute bottom-0 right-0 flex h-[42px] w-12 items-center justify-center rounded-xl text-mist/45 transition hover:text-turquoise-300 focus:outline-none focus-visible:text-turquoise-300"
                                aria-label="Tampilkan password" aria-pressed="false">
                            <svg id="icon-eye" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <svg id="icon-eye-off" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                            </svg>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn-primary w-full">Masuk</button>
            </form>
        </div>

        <p class="mt-6 text-center text-xs text-mist/35">Sistem informasi madrasah</p>
    </div>
    <script src="<?= base_url('assets/lib/aos.js') ?>"></script>
    <script>
        if (window.AOS) {
            AOS.init({ once: true, duration: 450 });
        }
    </script>
    <script>
        const toggle = document.getElementById('toggle-password');
        const input = document.getElementById('password');
        if (toggle && input) {
            toggle.addEventListener('click', () => {
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                document.getElementById('icon-eye').classList.toggle('hidden', show);
                document.getElementById('icon-eye-off').classList.toggle('hidden', !show);
                toggle.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
                toggle.setAttribute('aria-pressed', String(show));
            });
        }
    </script>
</body>
</html>