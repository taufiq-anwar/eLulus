<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pengumuman Kelulusan</title>
  <style>
    :root { --primary: #1d4ed8; --bg: #f8fafc; --card: #ffffff; --text: #0f172a; }
    body { font-family: system-ui, -apple-system, sans-serif; background: var(--bg); color: var(--text); display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 1rem; }
    .card { background: var(--card); width: 100%; max-width: 460px; padding: 2rem; border-radius: 14px; box-shadow: 0 10px 25px rgba(0,0,0,0.07); }
    h1 { font-size: 1.4rem; margin: 0 0 0.25rem; text-align: center; }
    p.sub { color: #64748b; font-size: 0.92rem; text-align: center; margin: 0 0 1.5rem; }
    .countdown-box { text-align: center; padding: 1.25rem; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; }
    .countdown-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.5rem; margin: 1rem 0; }
    .time-unit { background: #1e3a8a; color: #fff; padding: 0.75rem 0.25rem; border-radius: 8px; }
    .time-unit span { display: block; font-size: 1.5rem; font-weight: 700; line-height: 1.1; }
    .time-unit small { font-size: 0.72rem; text-transform: uppercase; opacity: 0.85; }
    .pesan-tutup { font-size: 0.88rem; color: #334155; margin: 0; line-height: 1.4; }
    label { display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.35rem; }
    input { width: 100%; padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 8px; margin-bottom: 1rem; box-sizing: border-box; font-size: 1rem; }
    button { width: 100%; background: var(--primary); color: #fff; border: none; padding: 0.85rem; border-radius: 8px; font-size: 1rem; font-weight: 600; cursor: pointer; }
    button:hover { background: #1e40af; }
    .result { margin-top: 1.5rem; padding: 1.25rem; border-radius: 10px; display: none; }
    .lulus { background: #ecfdf5; border: 1px solid #10b981; }
    .tidak-lulus { background: #fef2f2; border: 1px solid #ef4444; }
    .error { background: #fffbeb; border: 1px solid #f59e0b; color: #92400e; text-align: center; font-size: 0.92rem; }
    .btn-download { display: block; text-align: center; background: #059669; color: #fff; text-decoration: none; padding: 0.8rem; border-radius: 8px; font-weight: 600; margin-top: 1rem; }
    .btn-download:hover { background: #047857; }
    table { width: 100%; font-size: 0.92rem; border-collapse: collapse; }
    td { padding: 0.35rem 0; }
    td:first-child { color: #475569; width: 32%; }
    .hidden { display: none; }
  </style>
</head>
<body>
  <div class="card">
    <h1>Pengumuman Kelulusan</h1>
    <p class="sub" id="headerSub">Memuat informasi sekolah...</p>

    <!-- Panel Hitung Mundur -->
    <div id="countdownPanel" class="countdown-box hidden">
      <strong style="color:#1e40af; font-size:0.95rem;">Pengumuman Dibuka Dalam:</strong>
      <div class="countdown-grid">
        <div class="time-unit"><span id="cdHari">00</span><small>Hari</small></div>
        <div class="time-unit"><span id="cdJam">00</span><small>Jam</small></div>
        <div class="time-unit"><span id="cdMenit">00</span><small>Menit</small></div>
        <div class="time-unit"><span id="cdDetik">00</span><small>Detik</small></div>
      </div>
      <p class="pesan-tutup" id="pesanTutupText"></p>
    </div>

    <!-- Panel Form Cek Kelulusan -->
    <form id="cekForm" class="hidden">
      <label for="nisn">NISN</label>
      <input type="text" id="nisn" placeholder="Masukkan 10 digit NISN" required autocomplete="off">

      <label for="tgl">Tanggal Lahir</label>
      <input type="date" id="tgl" required>

      <button type="submit" id="btnSubmit">Cek Hasil Kelulusan</button>
    </form>

    <div id="hasilBox" class="result"></div>
  </div>

  <script>
    let appData = null;
    let serverTimeOffset = 0;

    function base64ToBuf(b64) {
      return Uint8Array.from(atob(b64), c => c.charCodeAt(0));
    }

    async function sha256Hex(text) {
      const data = new TextEncoder().encode(text);
      const hash = await crypto.subtle.digest('SHA-256', data);
      return Array.from(new Uint8Array(hash)).map(b => b.toString(16).padStart(2, '0')).join('');
    }

    async function deriveKey(password, salt) {
      const keyMaterial = await crypto.subtle.importKey(
        'raw', new TextEncoder().encode(password), 'PBKDF2', false, ['deriveKey']
      );
      return crypto.subtle.deriveKey(
        { name: 'PBKDF2', salt, iterations: 100000, hash: 'SHA-256' },
        keyMaterial,
        { name: 'AES-GCM', length: 256 },
        false,
        ['decrypt']
      );
    }

    async function decryptRecord(password, entry) {
      const salt = base64ToBuf(entry.salt);
      const iv = base64ToBuf(entry.iv);
      const cipher = base64ToBuf(entry.cipher);
      const key = await deriveKey(password, salt);
      const decrypted = await crypto.subtle.decrypt({ name: 'AES-GCM', iv }, key, cipher);
      return JSON.parse(new TextDecoder().decode(decrypted));
    }

    function startCountdown(targetTimestamp) {
      const cdPanel = document.getElementById('countdownPanel');
      const formEl = document.getElementById('cekForm');

      function updateTimer() {
        const now = Date.now() + serverTimeOffset;
        const diff = targetTimestamp - now;

        if (diff <= 0) {
          cdPanel.classList.add('hidden');
          formEl.classList.remove('hidden');
          return true;
        }

        cdPanel.classList.remove('hidden');
        formEl.classList.add('hidden');

        const days = Math.floor(diff / (1000 * 60 * 60 * 24));
        const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
        const minutes = Math.floor((diff / 1000 / 60) % 60);
        const seconds = Math.floor((diff / 1000) % 60);

        document.getElementById('cdHari').textContent = String(days).padStart(2, '0');
        document.getElementById('cdJam').textContent = String(hours).padStart(2, '0');
        document.getElementById('cdMenit').textContent = String(minutes).padStart(2, '0');
        document.getElementById('cdDetik').textContent = String(seconds).padStart(2, '0');
        return false;
      }

      if (!updateTimer()) {
        const timerId = setInterval(() => {
          if (updateTimer()) clearInterval(timerId);
        }, 1000);
      }
    }

    async function initApp() {
      try {
        const res = await fetch('./data.json', { cache: 'no-store' });
        if (!res.ok) throw new Error('Gagal memuat konfigurasi.');

        // Sinkronisasi waktu menggunakan header Date dari server GitHub
        const serverDateHeader = res.headers.get('Date');
        if (serverDateHeader) {
          const serverNow = new Date(serverDateHeader).getTime();
          if (!isNaN(serverNow)) {
            serverTimeOffset = serverNow - Date.now();
          }
        }

        appData = await res.json();
        const settings = appData.settings || {};

        document.title = `Pengumuman Kelulusan - ${settings.sekolah || ''}`;
        document.getElementById('headerSub').textContent = `${settings.sekolah || ''} — Tahun Ajaran ${settings.tahun_ajaran || ''}`;
        document.getElementById('pesanTutupText').textContent = settings.pesan_tutup || '';

        const targetTime = settings.waktu_buka ? new Date(settings.waktu_buka).getTime() : 0;
        if (targetTime && !isNaN(targetTime)) {
          startCountdown(targetTime);
        } else {
          document.getElementById('cekForm').classList.remove('hidden');
        }
      } catch (err) {
        document.getElementById('headerSub').textContent = 'Gagal memuat data pengumuman. Muat ulang halaman.';
      }
    }

    document.getElementById('cekForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const nisn = document.getElementById('nisn').value.trim();
      const tgl = document.getElementById('tgl').value.trim();
      const box = document.getElementById('hasilBox');
      const btn = document.getElementById('btnSubmit');

      btn.disabled = true;
      btn.textContent = 'Memeriksa...';
      box.style.display = 'none';

      try {
        const secretKey = `${nisn}:${tgl}`;
        const lookupHash = await sha256Hex(secretKey);
        const encryptedEntry = appData && appData.records ? appData.records[lookupHash] : null;

        if (!encryptedEntry) {
          box.className = 'result error';
          box.innerHTML = 'Data tidak ditemukan. Periksa kembali NISN dan Tanggal Lahir Anda.';
          box.style.display = 'block';
          return;
        }

        const siswa = await decryptRecord(secretKey, encryptedEntry);
        const isLulus = siswa.status === 'LULUS';
        const pdfPath = `skl/${encodeURIComponent(siswa.file_pdf)}`;

        box.className = `result ${isLulus ? 'lulus' : 'tidak-lulus'}`;
        box.innerHTML = `
          <table>
            <tr><td>Nama</td><td>: <strong>${siswa.nama}</strong></td></tr>
            <tr><td>NISN</td><td>: ${nisn}</td></tr>
            <tr><td>Kelas</td><td>: ${siswa.kelas}</td></tr>
            <tr><td>Status</td><td>: <strong>${siswa.status}</strong></td></tr>
          </table>
          ${isLulus && siswa.file_pdf ? `<a href="${pdfPath}" class="btn-download" download>Unduh SKL (PDF)</a>` : ''}
        `;
        box.style.display = 'block';
      } catch (err) {
        box.className = 'result error';
        box.innerHTML = 'Terjadi kesalahan saat memverifikasi data.';
        box.style.display = 'block';
      } finally {
        btn.disabled = false;
        btn.textContent = 'Cek Hasil Kelulusan';
      }
    });

    initApp();
  </script>
</body>
</html>