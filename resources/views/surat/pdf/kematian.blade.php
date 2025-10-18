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

    .label {
      display: inline-block;
      width: 130px;
      font-weight: bold;
      vertical-align: top;
    }

    .section p {
      margin: 1px 0;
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
    <p><span class="label">Nama Kepala Keluarga:</span> {{ $data['kepala_keluarga']['nama'] ?? '' }}</p>
    <p><span class="label">Nomor Kepala Keluarga:</span> {{ $data['kepala_keluarga']['no_kk'] ?? '' }}</p>
  </div>

  <div class="section">
    <h2>Data Jenazah</h2>
    <p><span class="label">Nama:</span> {{ $data['jenazah']['nama'] ?? '' }}</p>
    <p><span class="label">NIK:</span> {{ $data['jenazah']['nik'] ?? '' }}</p>
    <p><span class="label">Jenis Kelamin:</span> {{ $data['jenazah']['jenis_kelamin'] ?? '' }}</p>
    <p><span class="label">Tempat, Tanggal Lahir:</span> {{ $data['jenazah']['tempat_lahir'] ?? '' }}, {{ $data['jenazah']['tanggal_lahir'] ?? '' }}</p>
    <p><span class="label">Agama:</span> {{ $data['jenazah']['agama'] ?? '' }}</p>
    <p><span class="label">Pekerjaan:</span> {{ $data['jenazah']['pekerjaan'] ?? '' }}</p>
    <p><span class="label">Alamat:</span> {{ $data['jenazah']['alamat'] ?? '' }}</p>
    <p><span class="label">Anak ke:</span> {{ $data['jenazah']['anak_ke'] ?? '' }}</p>
    <p><span class="label">Tanggal Kematian:</span> {{ $data['jenazah']['tanggal_kematian'] ?? '' }}</p>
    <p><span class="label">Jam:</span> {{ $data['jenazah']['jam'] ?? '' }}</p>
    <p><span class="label">Sebab:</span> {{ $data['jenazah']['sebab'] ?? '' }}</p>
    <p><span class="label">Tempat Kematian:</span> {{ $data['jenazah']['tempat_kematian'] ?? '' }}</p>
    <p><span class="label">Yang Menerangkan:</span> {{ $data['jenazah']['penerang'] ?? '' }}</p>
  </div>

  {{-- AYAH --}}
  <div class="section">
    <h2>Data Ayah</h2>
    <p><span class="label">Nama:</span> {{ $data['ayah']['nama'] ?? '' }}</p>
    <p><span class="label">NIK:</span> {{ $data['ayah']['nik'] ?? '' }}</p>
    <p><span class="label">Tanggal Lahir:</span> {{ $data['ayah']['tanggal_lahir'] ?? '' }}</p>
    <p><span class="label">Pekerjaan:</span> {{ $data['ayah']['pekerjaan'] ?? '' }}</p>
    <p><span class="label">Alamat:</span> {{ $data['ayah']['alamat'] ?? '' }}</p>
  </div>

  {{-- IBU --}}
  <div class="section">
    <h2>Data Ibu</h2>
    <p><span class="label">Nama:</span> {{ $data['ibu']['nama'] ?? '' }}</p>
    <p><span class="label">NIK:</span> {{ $data['ibu']['nik'] ?? '' }}</p>
    <p><span class="label">Tanggal Lahir:</span> {{ $data['ibu']['tanggal_lahir'] ?? '' }}</p>
    <p><span class="label">Pekerjaan:</span> {{ $data['ibu']['pekerjaan'] ?? '' }}</p>
    <p><span class="label">Alamat:</span> {{ $data['ibu']['alamat'] ?? '' }}</p>
  </div>

  {{-- PELAPOR --}}
  <div class="section">
    <h2>Data Pelapor</h2>
    <p><span class="label">Nama:</span> {{ $data['pelapor']['nama'] ?? '' }}</p>
    <p><span class="label">NIK:</span> {{ $data['pelapor']['nik'] ?? '' }}</p>
    <p><span class="label">Tanggal Lahir:</span> {{ $data['pelapor']['tanggal_lahir'] ?? '' }}</p>
    <p><span class="label">Pekerjaan:</span> {{ $data['pelapor']['pekerjaan'] ?? '' }}</p>
    <p><span class="label">Alamat:</span> {{ $data['pelapor']['alamat'] ?? '' }}</p>
  </div>

  {{-- SAKSI I --}}
  <div class="section">
    <h2>Data Saksi I</h2>
    <p><span class="label">Nama:</span> {{ $data['saksi1']['nama'] ?? '' }}</p>
    <p><span class="label">NIK:</span> {{ $data['saksi1']['nik'] ?? '' }}</p>
    <p><span class="label">Tanggal Lahir:</span> {{ $data['saksi1']['tanggal_lahir'] ?? '' }}</p>
    <p><span class="label">Pekerjaan:</span> {{ $data['saksi1']['pekerjaan'] ?? '' }}</p>
    <p><span class="label">Alamat:</span> {{ $data['saksi1']['alamat'] ?? '' }}</p>
  </div>

  {{-- SAKSI II --}}
  <div class="section">
    <h2>Data Saksi II</h2>
    <p><span class="label">Nama:</span> {{ $data['saksi2']['nama'] ?? '' }}</p>
    <p><span class="label">NIK:</span> {{ $data['saksi2']['nik'] ?? '' }}</p>
    <p><span class="label">Tanggal Lahir:</span> {{ $data['saksi2']['tanggal_lahir'] ?? '' }}</p>
    <p><span class="label">Pekerjaan:</span> {{ $data['saksi2']['pekerjaan'] ?? '' }}</p>
    <p><span class="label">Alamat:</span> {{ $data['saksi2']['alamat'] ?? '' }}</p>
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