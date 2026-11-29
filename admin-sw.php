<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Pengaturan Kelulusan (Offline)</title>
  <style>
    :root { --primary: #0f172a; --accent: #2563eb; --bg: #f1f5f9; --card: #ffffff; }
    body { font-family: system-ui, -apple-system, sans-serif; background: var(--bg); color: #1e293b; margin: 0; padding: 2rem 1rem; }
    .container { max-width: 860px; margin: 0 auto; background: var(--card); padding: 2rem; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.06); }
    h1 { margin-top: 0; font-size: 1.5rem; border-bottom: 2px solid #e2e8f0; padding-bottom: 0.75rem; }
    h2 { font-size: 1.1rem; margin-top: 1.75rem; color: var(--primary); }
    .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    @media (max-width: 640px) { .grid { grid-template-columns: 1fr; } }
    label { display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.35rem; }
    input, select, textarea { width: 100%; padding: 0.65rem; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; font-size: 0.95rem; font-family: inherit; }
    textarea { height: 180px; font-family: monospace; font-size: 0.85rem; }
    .box-info { background: #eff6ff; border-left: 4px solid var(--accent); padding: 0.9rem 1rem; border-radius: 6px; font-size: 0.88rem; margin-bottom: 1rem; }
    .box-load { background: #f8fafc; border: 1px dashed #94a3b8; padding: 1rem; border-radius: 8px; margin-bottom: 1.25rem; }
    button { background: var(--accent); color: #fff; border: none; padding: 0.85rem 1.5rem; border-radius: 8px; font-size: 1rem; font-weight: 600; cursor: pointer; margin-top: 1.25rem; width: 100%; }
    button:hover { background: #1d4ed8; }
    .status { margin-top: 1rem; font-weight: 600; text-align: center; color: #059669; }
  </style>
</head>
<body>
  <div class="container">
    <h1>Pengaturan Aplikasi Kelulusan (Admin SW)</h1>

    <div class="box-load">
      <label for="loadExisting">Opsional: Muat <code>data.json</code> yang sudah ada (jika hanya ingin mengubah jam hitung mundur)</label>
      <input type="file" id="loadExisting" accept=".json">
      <small id="loadedInfo" style="color:#475569; display:block; margin-top:0.4rem;">Belum ada file dimuat.</small>
    </div>

    <h2>1. Identitas & Jadwal Hitung Mundur</h2>
    <div class="grid">
      <div>
        <label for="namaSekolah">Nama Sekolah</label>
        <input type="text" id="namaSekolah" value="SMA Negeri 1 Contoh" required>
      </div>
      <div>
        <label for="tahunAjaran">Tahun Ajaran</label>
        <input type="text" id="tahunAjaran" value="2025/2026" required>
      </div>
      <div>
        <label for="waktuBuka">Tanggal & Jam Pengumuman Dibuka</label>
        <input type="datetime-local" id="waktuBuka" required>
      </div>
      <div>
        <label for="zonaWaktu">Zona Waktu Sekolah</label>
        <select id="zonaWaktu">
          <option value="+07:00" selected>WIB (UTC+7)</option>
          <option value="+08:00">WITA (UTC+8)</option>
          <option value="+09:00">WIT (UTC+9)</option>
        </select>
      </div>
    </div>

    <div style="margin-top: 1rem;">
      <label for="pesanTutup">Pesan Saat Hitung Mundur Berjalan</label>
      <input type="text" id="pesanTutup" value="Pengumuman kelulusan dan unduhan SKL akan dibuka otomatis saat hitung mundur selesai.">
    </div>

    <h2>2. Data Siswa & Nama File PDF SKL</h2>
    <div class="box-info">
      <strong>Salin langsung dari Excel (tanpa baris judul/header) dengan urutan 6 kolom:</strong><br>
      <code>NISN [Tab] Tanggal_Lahir [Tab] Nama_Siswa [Tab] Kelas [Tab] Status [Tab] Nama_File_PDF</code><br><br>
      <strong>Contoh:</strong><br>
      <code>0051234567	2008-05-14	BUDI SANTOSO	XII IPA 1	LULUS	0051234567_a91c.pdf</code><br>
      <small>*Format tanggal lahir mendukung <code>YYYY-MM-DD</code> maupun <code>DD/MM/YYYY</code>. Kosongkan kotak di bawah jika Anda memuat <code>data.json</code> lama dan tidak mengubah data siswa.</small>
    </div>

    <textarea id="rawInput" placeholder="Tempel baris data siswa dari Excel di sini..."></textarea>

    <button onclick="buildPackage()">Simpan Pengaturan & Unduh data.json</button>
    <div id="statusMsg" class="status"></div>
  </div>

  <script>
    let existingRecords = {};

    // Set default waktu buka ke besok jam 10:00
    (function initDefaultTime() {
      const tomorrow = new Date(Date.now() + 86400000);
      const yyyy = tomorrow.getFullYear();
      const mm = String(tomorrow.getMonth() + 1).padStart(2, '0');
      const dd = String(tomorrow.getDate()).padStart(2, '0');
      document.getElementById('waktuBuka').value = `${yyyy}-${mm}-${dd}T10:00`;
    })();

    // Fitur muat data.json lama
    document.getElementById('loadExisting').addEventListener('change', async (e) => {
      const file = e.target.files[0];
      if (!file) return;
      try {
        const text = await file.text();
        const parsed = JSON.parse(text);
        if (parsed.settings) {
          document.getElementById('namaSekolah').value = parsed.settings.sekolah || '';
          document.getElementById('tahunAjaran').value = parsed.settings.tahun_ajaran || '';
          document.getElementById('pesanTutup').value = parsed.settings.pesan_tutup || '';
          if (parsed.settings.waktu_buka) {
            // Ambil bagian YYYY-MM-DDTHH:mm dan offset zona waktu
            const match = parsed.settings.waktu_buka.match(/^(\d{4}-\d{2}-\d{2}T\d{2}:\d{2})(?::\d{2})?([+-]\d{2}:\d{2})?$/);
            if (match) {
              document.getElementById('waktuBuka').value = match[1];
              if (match[2]) document.getElementById('zonaWaktu').value = match[2];
            }
          }
        }
        if (parsed.records) {
          existingRecords = parsed.records;
          const total = Object.keys(existingRecords).length;
          document.getElementById('loadedInfo').textContent = `Berhasil memuat ${total} data siswa terenkripsi dari file lama.`;
        }
      } catch (err) {
        alert('File JSON tidak valid.');
      }
    });

    function normalizeDate(dateStr) {
      const clean = dateStr.trim();
      // Ubah DD/MM/YYYY atau DD-MM-YYYY menjadi YYYY-MM-DD
      const dmy = clean.match(/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/);
      if (dmy) {
        return `${dmy[3]}-${dmy[2].padStart(2, '0')}-${dmy[1].padStart(2, '0')}`;
      }
      return clean;
    }

    function bufToBase64(buf) {
      return btoa(String.fromCharCode(...new Uint8Array(buf)));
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
        ['encrypt']
      );
    }

    async function encryptRecord(password, payloadObj) {
      const salt = crypto.getRandomValues(new Uint8Array(16));
      const iv = crypto.getRandomValues(new Uint8Array(12));
      const key = await deriveKey(password, salt);
      const encoded = new TextEncoder().encode(JSON.stringify(payloadObj));
      const cipher = await crypto.subtle.encrypt({ name: 'AES-GCM', iv }, key, encoded);
      return {
        salt: bufToBase64(salt),
        iv: bufToBase64(iv),
        cipher: bufToBase64(cipher)
      };
    }

    async function buildPackage() {
      const sekolah = document.getElementById('namaSekolah').value.trim();
      const tahunAjaran = document.getElementById('tahunAjaran').value.trim();
      const waktuBuka = document.getElementById('waktuBuka').value.trim();
      const zonaWaktu = document.getElementById('zonaWaktu').value;
      const pesanTutup = document.getElementById('pesanTutup').value.trim();
      const raw = document.getElementById('rawInput').value.trim();
      const statusMsg = document.getElementById('statusMsg');

      if (!sekolah || !waktuBuka) {
        return alert('Nama sekolah dan tanggal/jam buka wajib diisi.');
      }

      statusMsg.textContent = 'Memproses pengaturan dan enkripsi...';

      let records = { ...existingRecords };

      if (raw) {
        records = {};
        const lines = raw.split(/\r?\n/);
        for (const line of lines) {
          if (!line.trim()) continue;
          const cols = line.includes('\t') ? line.split('\t') : line.split(/[;,]/);
          if (cols.length < 6) {
            statusMsg.textContent = '';
            return alert(`Baris tidak lengkap (harus 6 kolom): ${line}`);
          }
          const nisn = cols[0].trim();
          const tgl = normalizeDate(cols[1]);
          const nama = cols[2].trim();
          const kelas = cols[3].trim();
          const status = cols[4].trim().toUpperCase();
          const filePdf = cols[5].trim();

          const secretKey = `${nisn}:${tgl}`;
          const lookupHash = await sha256Hex(secretKey);
          records[lookupHash] = await encryptRecord(secretKey, {
            nama,
            kelas,
            status,
            file_pdf: filePdf
          });
        }
      }

      if (Object.keys(records).length === 0) {
        statusMsg.textContent = '';
        return alert('Data siswa masih kosong. Silakan tempel data dari Excel atau muat file data.json lama.');
      }

      const finalData = {
        settings: {
          sekolah,
          tahun_ajaran: tahunAjaran,
          waktu_buka: `${waktuBuka}:00${zonaWaktu}`,
          pesan_tutup: pesanTutup
        },
        records
      };

      const blob = new Blob([JSON.stringify(finalData)], { type: 'application/json' });
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = 'data.json';
      a.click();
      URL.revokeObjectURL(url);

      statusMsg.textContent = `Selesai! File data.json siap diunggah ke GitHub (${Object.keys(records).length} siswa).`;
    }
  </script>
</body>
</html>