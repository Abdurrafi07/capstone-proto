<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Surat Keterangan Kematian</title>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Javanese&display=swap" rel="stylesheet">

  <style>
    @page {
      size: A4;
      margin: 1.3cm;
    }

    @media print {
      .controls {
        display: none;
      }
      body {
        margin: 0;
        padding: 0;
        font-size: 9pt;
        line-height: 1.1;
        transform: scale(0.97);
        transform-origin: top left;
      }
      .section {
        page-break-inside: avoid;
      }
    }

    body {
      font-family: "Times New Roman", serif;
      padding: 10px 35px;
      max-width: 794px;
      margin: auto;
      background: white;
      color: black;
      font-size: 9pt;
      line-height: 1.1;
    }

    /* --- KOP SURAT --- */
    .kop-container {
      position: relative;
      text-align: center;
      margin-bottom: 4px;
    }

    .kop-logo {
      position: absolute;
      top: 0;
      left: 0;
      width: 60px;
    }

    .kop-teks div {
      line-height: 1.05;
      font-size: 10pt;
      margin: 0;
    }

    .kop-jawa {
      font-family: 'Noto Sans Javanese', sans-serif !important;
      font-size: 10pt;
    }

    hr {
      border: 1px solid black;
      margin: 4px 0 6px 0;
    }

    h1.title {
      text-align: center;
      text-decoration: underline;
      font-size: 11pt;
      margin: 0;
    }

    .nomor-surat {
      text-align: center;
      font-size: 9pt;
      margin: 0 0 4px 0;
    }

    /* --- BAGIAN DATA --- */
    .section {
      margin-top: 0.4rem;
    }

    .section h2 {
      font-size: 9pt;
      font-weight: bold;
      margin: 0.3rem 0 0.1rem;
      text-transform: uppercase;
      border-bottom: 1px solid #ccc;
      padding-bottom: 1px;
    }

    /* --- BARIS DATA RAPIH DENGAN TITIK DUA --- */
    .row {
      display: table;
      width: 100%;
      margin: 1px 0;
    }

    .cell-label {
      display: table-cell;
      width: 150px;
      font-weight: bold;
      vertical-align: top;
    }

    .cell-sep {
      display: table-cell;
      width: 10px;
      text-align: center;
    }

    .cell-value {
      display: table-cell;
      vertical-align: top;
    }

    /* --- TANDA TANGAN --- */
    .ttd-section {
      margin-top: 1rem;
      width: 100%;
      clear: both;
    }

    .ttd-kanan {
      width: 45%;
      text-align: center;
      float: right;
    }

    .ttd-kanan p {
      margin: 2px 0;
    }

    .ttd-space {
      height: 45px;
    }
  </style>
</head>
<body>
  {{-- KOP SURAT --}}
  <div class="kop-container">
    <img src="{{ asset('images/logo.png') }}" alt="Logo Desa" class="kop-logo" />
    <div class="kop-teks">
      <div><b>{{ strtoupper($desa['kabupaten'] ?? 'PEMERINTAH KABUPATEN SLEMAN') }}</b></div>
      <div><b>{{ strtoupper($desa['kapanewon'] ?? 'KAPANEWON GAMPING') }}</b></div>
      <div><b>{{ strtoupper($desa['kalurahan'] ?? 'PEMERINTAH KALURAHAN AMBARKETAWANG') }}</b></div>
      <div class="kop-jawa">{{ $desa['aksara_jawa'] ?? 'ꦥꦼꦩꦺꦫꦶꦤ꧀ꦛ ꦏꦭꦸꦫꦃꦲꦤ꧀ ꦄꦩ꧀ꦧꦂꦏꦼꦠꦮꦁ' }}</div>
      <div style="font-size: 7pt; margin-top: 1px">
        {{ $desa['alamat'] ?? 'Jl. Wates Km 5, Ambarketawang, Gamping, Sleman, 55294' }}<br />
        Telp. {{ $desa['telepon'] ?? '(0274) 797496' }} —
        Website: {{ $desa['website'] ?? 'ambarketawangsid.slemankab.go.id' }}
      </div>
    </div>
  </div>

  <hr />
  <h1 class="title">SURAT KETERANGAN KEMATIAN</h1>
  <p class="nomor-surat">Nomor: {{ $nomor_surat ?? '474.3/XX/VII/2025' }}</p>

  {{-- DATA --}}
  <div class="section">
    <div class="row"><div class="cell-label">Nama Kepala Keluarga</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['kepala_keluarga']['nama'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">Nomor Kepala Keluarga</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['kepala_keluarga']['no_kk'] ?? '' }}</div></div>
  </div>

  {{-- JENAZAH --}}
  <div class="section">
    <h2>Data Jenazah</h2>
    <div class="row"><div class="cell-label">Nama</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['jenazah']['nama'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">NIK</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['jenazah']['nik'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">Jenis Kelamin</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['jenazah']['jenis_kelamin'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">Tempat, Tanggal Lahir</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['jenazah']['tempat_lahir'] ?? '' }}, {{ $data['jenazah']['tanggal_lahir'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">Agama</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['jenazah']['agama'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">Pekerjaan</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['jenazah']['pekerjaan'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">Alamat</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['jenazah']['alamat'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">Anak ke</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['jenazah']['anak_ke'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">Tanggal Kematian</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['jenazah']['tanggal_kematian'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">Jam</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['jenazah']['jam'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">Sebab</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['jenazah']['sebab'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">Tempat Kematian</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['jenazah']['tempat_kematian'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">Yang Menerangkan</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['jenazah']['penerang'] ?? '' }}</div></div>
  </div>

  {{-- AYAH --}}
  <div class="section">
    <h2>Data Ayah</h2>
    <div class="row"><div class="cell-label">Nama</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['ayah']['nama'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">NIK</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['ayah']['nik'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">Tanggal Lahir</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['ayah']['tanggal_lahir'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">Pekerjaan</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['ayah']['pekerjaan'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">Alamat</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['ayah']['alamat'] ?? '' }}</div></div>
  </div>

  {{-- IBU --}}
  <div class="section">
    <h2>Data Ibu</h2>
    <div class="row"><div class="cell-label">Nama</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['ibu']['nama'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">NIK</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['ibu']['nik'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">Tanggal Lahir</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['ibu']['tanggal_lahir'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">Pekerjaan</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['ibu']['pekerjaan'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">Alamat</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['ibu']['alamat'] ?? '' }}</div></div>
  </div>

  {{-- PELAPOR --}}
  <div class="section">
    <h2>Data Pelapor</h2>
    <div class="row"><div class="cell-label">Nama</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['pelapor']['nama'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">NIK</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['pelapor']['nik'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">Tanggal Lahir</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['pelapor']['tanggal_lahir'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">Pekerjaan</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['pelapor']['pekerjaan'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">Alamat</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['pelapor']['alamat'] ?? '' }}</div></div>
  </div>

  {{-- SAKSI I --}}
  <div class="section">
    <h2>Data Saksi I</h2>
    <div class="row"><div class="cell-label">Nama</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['saksi1']['nama'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">NIK</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['saksi1']['nik'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">Tanggal Lahir</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['saksi1']['tanggal_lahir'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">Pekerjaan</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['saksi1']['pekerjaan'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">Alamat</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['saksi1']['alamat'] ?? '' }}</div></div>
  </div>

  {{-- SAKSI II --}}
  <div class="section">
    <h2>Data Saksi II</h2>
    <div class="row"><div class="cell-label">Nama</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['saksi2']['nama'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">NIK</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['saksi2']['nik'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">Tanggal Lahir</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['saksi2']['tanggal_lahir'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">Pekerjaan</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['saksi2']['pekerjaan'] ?? '' }}</div></div>
    <div class="row"><div class="cell-label">Alamat</div><div class="cell-sep">:</div><div class="cell-value">{{ $data['saksi2']['alamat'] ?? '' }}</div></div>
  </div>

  {{-- TANDA TANGAN --}}
  <div class="ttd-section">
    <div class="ttd-kanan">
      <p>{{ $desa['kalurahan'] ?? 'Ambarketawang' }}, {{ $tanggal_surat ?? now()->translatedFormat('d F Y') }}</p>
      <p><b>Lurah {{ $desa['kalurahan'] ?? 'Ambarketawang' }}</b></p>
      <div class="ttd-space"></div>
      <p><b><u>{{ $kepala_desa['nama'] ?? '(Nama Lurah)' }}</u></b></p>
      <p>NIP. {{ $kepala_desa['nip'] ?? '123456789' }}</p>
    </div>
  </div>
</body>
</html>
