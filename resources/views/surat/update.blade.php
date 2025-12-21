<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Preview Surat Kelahiran</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
      min-height: 100vh;
    }

    .header {
      background: linear-gradient(135deg, #1D4ED8 100%, #3B82F6 100%);
      padding: 20px;
      text-align: center;
      border-radius: 8px;
      margin-bottom: 20px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .btn-back {
      background: white;
      color: #1976d2;
      border: none;
      padding: 10px 24px;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      font-size: 13px;
      letter-spacing: 0.5px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }

    .btn-back:hover {
      background: #f5f5f5;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .container {
      max-width: 210mm;
      margin: 40px auto;
      padding: 0 20px;
    }

    .surat-container {
      width: 210mm;
      background: white;
      padding: 12mm;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
      margin: 0 auto 30px;
      overflow: hidden;
    }

    .judul-surat {
      text-align: center;
      margin-top: 0;
      margin-bottom: 10px;
    }

    .judul-surat h1 {
      color: #000;
      font-size: 13px;
      font-weight: 700;
    }

    .judul-surat p {
      font-size: 9px;
      color: #000;
    }

    .data-header {
      background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
      padding: 5px 10px;
      border-radius: 4px;
      margin-bottom: 10px;
    }

    .data-header p {
      color: #424242;
      font-size: 9px;
      font-weight: 500;
      line-height: 1.3;
      margin-bottom: 2px;
    }

    .section {
      margin-bottom: 10px;
    }

    .section-title {
      color: #000;
      font-size: 10px;
      font-weight: 700;
      margin-bottom: 4px;
      background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
      padding: 3px 8px;
      border-radius: 3px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    table tr {
      border-bottom: 1px solid #f0f0f0;
    }

    table td {
      padding: 2px 8px;
      font-size: 9px;
      color: #000;
    }

    table td:first-child {
      width: 160px;
      font-weight: 500;
      color: #424242;
    }

    .grid-2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
    }

    .saksi {
      background: #fafafa;
      padding: 6px 8px;
      border-radius: 4px;
      box-shadow: 0 0 4px rgba(0,0,0,0.05);
    }

    .saksi p {
      font-size: 9px;
      font-weight: 600;
      margin-bottom: 4px;
    }

    .ttd-container {
      margin-top: 16px;
      display: flex;
      justify-content: flex-end;
    }

    .ttd {
      text-align: center;
      min-width: 160px;
    }

    .ttd p {
      color: #000;
      font-size: 9px;
      margin: 2px 0;
    }

    .ttd-space {
      height: 35px;
    }

    .ttd p.nama-ttd {
      font-weight: 600;
    }

    .btn-group {
      display: flex;
      justify-content: center;
      gap: 20px;
      padding-bottom: 40px;
    }

    .btn-cancel, .btn-print {
      padding: 10px 30px;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      font-size: 13px;
      transition: all 0.3s ease;
    }

    .btn-cancel {
      background: white;
      color: #616161;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .btn-print {
      background: linear-gradient(135deg, #42a5f5 0%, #1976d2 100%);
      color: white;
      box-shadow: 0 4px 15px rgba(25, 118, 210, 0.3);
    }

    @media print {
      body { background: white; }
      .header, .btn-group { display: none; }
      .surat-container { box-shadow: none; width: 210mm; padding: 10mm; }
      @page { size: A4; margin: 0; }
    }
  </style>
</head>
<body>
  <div class="header">
    <button class="btn-back" onclick="window.history.back()">Kembali</button>
  </div>

  <div class="container">
    <div class="surat-container">
      <div class="judul-surat">
        <h1>PELAPORAN PENCATATAN KELAHIRAN</h1>
      </div>

      <div class="data-header">
        <p>Nama Kepala Keluarga: Carkes</p>
        <p>Nomor Kartu Keluarga: 1234567891234567</p>
      </div>

      <div class="section">
        <div class="section-title">I. DATA ANAK</div>
        <table>
          <tr><td>1. Nama Lengkap</td><td>: Joni</td></tr>
          <tr><td>2. Jenis Kelamin</td><td>: Laki-laki</td></tr>
          <tr><td>3. Tempat Dilahirkan</td><td>: Sleman</td></tr>
          <tr><td>4. Tempat Kelahiran</td><td>: Rumah Sakit</td></tr>
          <tr><td>5. Tanggal Lahir</td><td>: 20 Mei 2050</td></tr>
          <tr><td>6. Pukul</td><td>: 18.40</td></tr>
          <tr><td>7. Jenis Kelahiran</td><td>: Tunggal</td></tr>
          <tr><td>8. Kelahiran ke</td><td>: 1</td></tr>
          <tr><td>9. Penolong Kelahiran</td><td>: Bidan</td></tr>
          <tr><td>10. Berat Bayi</td><td>: 3.2 kg</td></tr>
          <tr><td>11. Panjang Bayi</td><td>: 49 cm</td></tr>
        </table>
      </div>

      <div class="section">
        <div class="section-title">II. DATA IBU</div>
        <table>
          <tr><td>1. NIK</td><td>: 11223344556778899</td></tr>
          <tr><td>2. Nama Lengkap</td><td>: Meijin</td></tr>
          <tr><td>3. Tanggal Lahir / Umur</td><td>: 2 Juli 1998 / 27 Tahun</td></tr>
          <tr><td>4. Pekerjaan</td><td>: Tidak Bekerja</td></tr>
          <tr><td>5. Alamat</td><td>: Bantul, Kasihan</td></tr>
        </table>
      </div>

      <div class="section">
        <div class="section-title">III. DATA AYAH</div>
        <table>
          <tr><td>1. NIK</td><td>: 11223344556778889</td></tr>
          <tr><td>2. Nama Lengkap</td><td>: Carkes</td></tr>
          <tr><td>3. Tanggal Lahir / Umur</td><td>: 20 Maret 1999 / 51 Tahun</td></tr>
          <tr><td>4. Pekerjaan</td><td>: Petani</td></tr>
          <tr><td>5. Alamat</td><td>: Bantul, Kasihan</td></tr>
        </table>
      </div>

      <div class="section">
        <div class="section-title">IV. DATA PELAPOR</div>
        <table>
          <tr><td>1. NIK</td><td>: 11223344556778859</td></tr>
          <tr><td>2. Nama Lengkap</td><td>: Meijin</td></tr>
          <tr><td>3. Tanggal Lahir / Umur</td><td>: 2 Juli 1998 / 27 Tahun</td></tr>
          <tr><td>4. Pekerjaan</td><td>: Tidak Bekerja</td></tr>
          <tr><td>5. Alamat</td><td>: Bantul, Kasihan</td></tr>
        </table>
      </div>

      <!-- Bagian Saksi Sejajar -->
      <div class="section">
        <div class="section-title">V. DATA SAKSI</div>
        <div class="grid-2">
          <div class="saksi">
            <table>
              <tr><td>1. NIK</td><td>: 11223344556778869</td></tr>
              <tr><td>2. Nama Lengkap</td><td>: Rano</td></tr>
              <tr><td>3. Tanggal Lahir / Umur</td><td>: 15 Mei 1990 / 34 Tahun</td></tr>
              <tr><td>4. Pekerjaan</td><td>: Swasta</td></tr>
              <tr><td>5. Alamat</td><td>: Bantul, Kasihan</td></tr>
            </table>
          </div>

          <div class="saksi">
            <table>
              <tr><td>1. NIK</td><td>: 11223344556778809</td></tr>
              <tr><td>2. Nama Lengkap</td><td>: Rio</td></tr>
              <tr><td>3. Tanggal Lahir / Umur</td><td>: 12 Juni 1991 / 33 Tahun</td></tr>
              <tr><td>4. Pekerjaan</td><td>: Swasta</td></tr>
              <tr><td>5. Alamat</td><td>: Bantul, Kasihan</td></tr>
            </table>
          </div>
        </div>
      </div>
      <!-- End Bagian Saksi -->

      <div class="ttd-container">
        <div class="ttd">
          <p>Sleman, 20 Mei 2050</p>
          <p>Kepala Desa</p>
          <div class="ttd-space"></div>
          <p class="nama-ttd">Joni</p>
        </div>
      </div>
    </div>

    <div class="btn-group">
      <button class="btn-cancel" onclick="window.history.back()">Batal</button>
      <button class="btn-print" onclick="window.print()">Cetak</button>
    </div>
  </div>
</body>
</html>