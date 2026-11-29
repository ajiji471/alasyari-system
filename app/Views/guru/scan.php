<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="space-y-4">
    <div>
        <p class="text-xs uppercase tracking-wide text-mist/45">Absensi harian</p>
        <h1 class="font-display text-2xl font-semibold">Scan Absensi</h1>
        <p class="mt-1 text-sm text-mist/55">Arahkan kamera ke QR yang ditampilkan admin, atau masukkan kode secara manual.</p>
    </div>

    <?= $this->include('_flash') ?>

    <?php if ($sudah !== null): ?>
        <div class="rounded-2xl border border-turquoise-500/40 bg-turquoise-500/10 px-4 py-3 text-sm text-turquoise-100">
            Anda sudah tercatat hadir hari ini pukul <?= esc(substr((string) $sudah['jam_scan'], 0, 5)) ?>.
        </div>
    <?php endif ?>

    <div class="grid gap-4 lg:grid-cols-[22rem_1fr]" data-testid="scan-area">
        <div class="glass space-y-3 p-4">
            <div id="reader" class="overflow-hidden rounded-xl bg-black/60" style="min-height: 240px;"></div>
            <div class="flex gap-2">
                <button type="button" id="scan-start" class="btn-primary flex-1">Mulai kamera</button>
                <button type="button" id="scan-stop" class="btn-ghost flex-1" disabled>Hentikan</button>
            </div>
            <p id="scan-status" class="min-h-[2.5rem] text-xs text-mist/55" data-testid="scan-result">
                Kamera belum aktif. Jika kamera tidak tersedia, gunakan kode manual di samping.
            </p>
        </div>

        <div class="glass space-y-4 p-5">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-mist/55">Kode manual</p>
                <p class="mt-1 text-sm text-mist/55">Salin kode dari layar admin bila kamera tidak bisa dipakai.</p>
            </div>
            <form action="<?= site_url('scan-absensi') ?>" method="post" class="space-y-3" id="manual-form">
                <?= csrf_field() ?>
                <label class="field-label" for="token">Kode absensi</label>
                <input class="field-input font-mono text-xs" id="token" name="token" type="text" autocomplete="off" spellcheck="false" placeholder="Tempel kode di sini" required>
                <button type="submit" class="btn-primary w-full">Kirim absensi</button>
            </form>
            <p class="text-xs text-mist/40">Absensi hanya bisa dilakukan sekali setiap hari.</p>
        </div>
    </div>
</div>

<script src="<?= base_url('assets/lib/html5-qrcode.min.js') ?>"></script>
<script>
(function () {
    var scanner = null;
    var status = document.getElementById('scan-status');
    var startBtn = document.getElementById('scan-start');
    var stopBtn = document.getElementById('scan-stop');
    var tokenInput = document.getElementById('token');
    var form = document.getElementById('manual-form');

    function say(text, tone) {
        status.textContent = text;
        status.className = 'min-h-[2.5rem] text-xs ' + (tone === 'error' ? 'text-red-300' : 'text-mist/55');
    }

    function stopScanner() {
        if (!scanner) { return; }
        var current = scanner;
        scanner = null;
        current.stop().then(function () {
            current.clear();
            startBtn.disabled = false;
            stopBtn.disabled = true;
        }).catch(function () {});
    }

    startBtn.addEventListener('click', function () {
        if (!window.Html5Qrcode) {
            say('Pemindai kamera tidak tersedia di peramban ini. Gunakan kode manual.', 'error');
            return;
        }
        if (!scanner) {
            scanner = new window.Html5Qrcode('reader');
        }
        startBtn.disabled = true;
        say('Meminta izin kamera…');
        scanner.start(
            { facingMode: 'environment' },
            { fps: 10, qrbox: 240 },
            function (decoded) {
                tokenInput.value = decoded;
                say('Kode terbaca. Mengirim absensi…');
                stopScanner();
                form.requestSubmit();
            },
            function () {}
        ).then(function () {
            stopBtn.disabled = false;
            say('Kamera aktif. Arahkan ke QR madrasah.');
        }).catch(function () {
            startBtn.disabled = false;
            say('Kamera tidak dapat dibuka. Izinkan akses kamera atau gunakan kode manual.', 'error');
        });
    });

    stopBtn.addEventListener('click', stopScanner);
})();
</script>
<?= $this->endSection() ?>