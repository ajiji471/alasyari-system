<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="space-y-4">
    <div>
        <p class="text-xs uppercase tracking-wide text-mist/45">Absensi harian</p>
        <h1 class="font-display text-2xl font-semibold">QR Absensi Guru</h1>
        <p class="mt-1 text-sm text-mist/55">Tampilkan kode ini kepada guru untuk dicatat kehadirannya hari ini (<?= esc($tanggal_label) ?>).</p>
    </div>

    <?= $this->include('_flash') ?>

    <div class="grid gap-4 lg:grid-cols-[22rem_1fr]">
        <div class="glass flex flex-col items-center gap-3 p-6 text-center">
            <p class="text-xs font-semibold uppercase tracking-wide text-mist/55">Kode hari ini</p>
            <div class="rounded-2xl bg-white p-3 shadow-panel">
                <div id="qr-box" class="grid h-[264px] w-[264px] place-items-center" aria-label="Kode QR absensi hari ini"></div>
            </div>
            <p class="text-xs text-mist/50">Kode cadangan bila kamera bermasalah:</p>
            <p id="qr-token" class="w-full select-all break-all rounded-xl border border-white/10 bg-[#0E2929] px-3 py-2 font-mono text-[11px] text-turquoise-200"><?= esc($token) ?></p>
            <button type="button" id="qr-refresh" class="btn-ghost w-full">Muat ulang</button>
        </div>

        <div class="space-y-4">
            <div class="grid gap-3 sm:grid-cols-3">
                <div class="glass px-4 py-3">
                    <p class="text-xs text-mist/50">Sudah hadir</p>
                    <p id="stat-hadir" class="font-display text-2xl font-semibold text-turquoise-300"><?= esc($hadir) ?></p>
                </div>
                <div class="glass px-4 py-3">
                    <p class="text-xs text-mist/50">Belum hadir</p>
                    <p id="stat-belum" class="font-display text-2xl font-semibold text-amber-300"><?= esc($total - $hadir) ?></p>
                </div>
                <div class="glass px-4 py-3">
                    <p class="text-xs text-mist/50">Total guru aktif</p>
                    <p id="stat-total" class="font-display text-2xl font-semibold"><?= esc($total) ?></p>
                </div>
            </div>

            <div class="glass overflow-x-auto p-2 sm:p-4">
                <table class="data-table min-w-[360px]">
                    <thead><tr><th>Guru</th><th>Status</th><th class="text-right">Jam</th></tr></thead>
                    <tbody id="status-body">
                        <?php foreach ($guru as $g): ?>
                            <tr>
                                <td class="font-medium"><?= esc($g['nama']) ?></td>
                                <td>
                                    <?php if ($g['hadir']): ?>
                                        <span class="badge badge-hadir">Hadir</span>
                                    <?php else: ?>
                                        <span class="badge badge-C">Belum</span>
                                    <?php endif ?>
                                </td>
                                <td class="text-right"><?= $g['hadir'] ? esc(substr((string) $g['jam_scan'], 0, 5)) : '—' ?></td>
                            </tr>
                        <?php endforeach ?>
                        <?php if ($guru === []): ?><tr><td colspan="3" class="text-center text-mist/50">Belum ada guru aktif.</td></tr><?php endif ?>
                    </tbody>
                </table>
                <p class="mt-3 px-2 text-xs text-mist/40">Diperbarui otomatis setiap 30 detik.</p>
            </div>
        </div>
    </div>
</div>

<script src="<?= base_url('assets/lib/qrcode.min.js') ?>"></script>
<script>
(function () {
    var token = <?= json_encode($token, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    var box = document.getElementById('qr-box');

    function draw(value) {
        if (!window.QRCode) { return; }
        box.textContent = '';
        new window.QRCode(box, {
            text: value,
            width: 264,
            height: 264,
            colorDark: '#04201F',
            colorLight: '#FFFFFF',
            correctLevel: window.QRCode.CorrectLevel.M
        });
    }

    function render(payload) {
        document.getElementById('qr-token').textContent = payload.token;
        document.getElementById('stat-hadir').textContent = payload.hadir;
        document.getElementById('stat-belum').textContent = payload.total - payload.hadir;
        document.getElementById('stat-total').textContent = payload.total;

        var body = document.getElementById('status-body');
        body.textContent = '';
        if (!payload.guru.length) {
            var empty = document.createElement('tr');
            var cell = document.createElement('td');
            cell.colSpan = 3;
            cell.className = 'text-center text-mist/50';
            cell.textContent = 'Belum ada guru aktif.';
            empty.appendChild(cell);
            body.appendChild(empty);
            return;
        }
        payload.guru.forEach(function (g) {
            var row = document.createElement('tr');
            var nama = document.createElement('td');
            nama.className = 'font-medium';
            nama.textContent = g.nama;
            var status = document.createElement('td');
            var badge = document.createElement('span');
            badge.className = g.hadir ? 'badge badge-hadir' : 'badge badge-C';
            badge.textContent = g.hadir ? 'Hadir' : 'Belum';
            status.appendChild(badge);
            var jam = document.createElement('td');
            jam.className = 'text-right';
            jam.textContent = g.hadir ? String(g.jam_scan).substring(0, 5) : '—';
            row.appendChild(nama);
            row.appendChild(status);
            row.appendChild(jam);
            body.appendChild(row);
        });
        if (token !== payload.token) {
            token = payload.token;
            draw(token);
        }
    }

    function refresh() {
        fetch(<?= json_encode(site_url('qr-absensi/status')) ?>, { headers: { 'Accept': 'application/json' } })
            .then(function (res) { return res.ok ? res.json() : Promise.reject(res.status); })
            .then(render)
            .catch(function () {});
    }

    draw(token);
    document.getElementById('qr-refresh').addEventListener('click', refresh);
    setInterval(refresh, 30000);
})();
</script>
<?= $this->endSection() ?>