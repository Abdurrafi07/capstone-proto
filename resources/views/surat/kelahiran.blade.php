@extends('layouts.form')

@section('title', 'Surat Keterangan Kelahiran')

@section('content')

<!-- KOP SURAT -->
<div class="text-center mb-6">
  <div class="text-sm text-gray-700 leading-tight">
    <p>KALURAHAN : AMBARKETAWANG</p>
    <p>KAPANEWON : GAMPING</p>
    <p>KABUPATEN/KOTA : SLEMAN</p>
  </div>
  <h1 class="text-xl font-bold mt-4 uppercase">Surat Keterangan Kelahiran</h1>
  <p class="text-gray-700">Nomor : 052/AMB/VI/2025</p>
  <div class="border-b border-gray-300 my-4"></div>
</div>

<form action="{{ route('surat.preview', ['jenis' => $jenis]) }}" method="POST" class="space-y-6">
  @csrf
  <input type="hidden" name="jenis" value="{{ $jenis }}">

  <!-- DATA KEPALA KELUARGA -->
  <div class="bg-gray-50 rounded-xl p-8">
    <h2 class="font-semibold text-gray-800 mb-6 uppercase">Data Kepala Keluarga</h2>
    <div class="space-y-4">
      <div>
        <label class="block text-sm font-medium text-gray-700">Nama Kepala Keluarga</label>
        <input id="nama_kepala_keluarga" name="nama_kepala_keluarga" type="text" class="w-full border border-gray-300 rounded-md p-2">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Nomor Kartu Keluarga</label>
        <input id="no_kk" name="no_kk" type="text" class="w-full border border-gray-300 rounded-md p-2">
      </div>
    </div>
  </div>

  <!-- DATA ANAK -->
  <div class="bg-gray-50 rounded-xl p-8">
    <h2 class="font-semibold text-gray-800 mb-6 uppercase">Data Anak</h2>
    <div class="space-y-4">

      <div>
        <label class="block text-sm font-medium text-gray-700">NIK</label>
        <input name="nik_anak" type="text" class="w-full border border-gray-300 rounded-md p-2">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
        <input name="nama_anak" type="text" class="w-full border border-gray-300 rounded-md p-2">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
        <select name="jenis_kelamin" class="w-full border border-gray-300 rounded-md p-2">
          <option value="">Pilih Jenis Kelamin</option>
          <option value="Laki-laki">Laki-laki</option>
          <option value="Perempuan">Perempuan</option>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Anak ke</label>
        <input name="anak_ke" type="number" class="w-full border border-gray-300 rounded-md p-2">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Tempat Dilahirkan</label>
        <select name="tempat_dilahirkan" class="w-full border border-gray-300 rounded-md p-2">
          <option value="">Pilih Tempat</option>
          <option value="Rumah Sakit">Rumah Sakit</option>
          <option value="Puskesmas">Puskesmas</option>
          <option value="Rumah">Rumah</option>
          <option value="Lainnya">Lainnya</option>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Tempat Kelahiran</label>
        <input name="tempat_kelahiran" type="text" class="w-full border border-gray-300 rounded-md p-2" placeholder="Contoh: RS Panti Rapih, Yogyakarta">
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-end">
        <div>
          <label class="block text-sm font-medium text-gray-700">Hari dan Tanggal Lahir</label>
          <input id="tgl_anak" name="tgl_anak" type="date" class="w-full border border-gray-300 rounded-md p-2">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Umur</label>
          <div class="flex items-center">
            <input id="umur_anak" name="umur_anak" type="number" readonly class="border border-gray-300 rounded-md p-2 w-24 bg-gray-100">
            <span class="ml-2">tahun</span>
          </div>
        </div>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Pukul</label>
        <input name="pukul" type="time" class="w-full border border-gray-300 rounded-md p-2">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Jenis Kelahiran</label>
        <select name="jenis_kelahiran" class="w-full border border-gray-300 rounded-md p-2">
          <option value="">Pilih Jenis</option>
          <option value="Tunggal">Tunggal</option>
          <option value="Kembar 2">Kembar 2</option>
          <option value="Kembar 3">Kembar 3</option>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Penolong Kelahiran</label>
        <select name="penolong_kelahiran" class="w-full border border-gray-300 rounded-md p-2">
          <option value="">Pilih Penolong</option>
          <option value="Dokter">Dokter</option>
          <option value="Bidan">Bidan</option>
          <option value="Perawat">Perawat</option>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Berat Bayi (kg)</label>
        <input name="berat_bayi" type="number" step="0.01" class="w-full border border-gray-300 rounded-md p-2" placeholder="Contoh: 3.2">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Panjang Bayi (cm)</label>
        <input name="panjang_bayi" type="number" step="0.1" class="w-full border border-gray-300 rounded-md p-2" placeholder="Contoh: 48">
      </div>

    </div>
  </div>

  <!-- DATA IBU KANDUNG -->
  <div class="bg-gray-50 rounded-xl p-8">
    <h2 class="font-semibold text-gray-800 mb-6 uppercase">Data Ibu Kandung</h2>
    <div class="space-y-4">

      <div>
        <label class="block text-sm font-medium text-gray-700">NIK</label>
        <input id="nik_ibu" name="nik_ibu" type="text" class="w-full border border-gray-300 rounded-md p-2">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
        <input id="nama_ibu" name="nama_ibu" type="text" class="w-full border border-gray-300 rounded-md p-2">
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-end">
        <div>
          <label class="block text-sm font-medium text-gray-700">Tanggal Lahir</label>
          <input id="tgl_ibu" name="tgl_ibu" type="date" class="w-full border border-gray-300 rounded-md p-2">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Umur</label>
          <div class="flex items-center">
            <input id="umur_ibu" name="umur_ibu" type="number" readonly class="border border-gray-300 rounded-md p-2 w-24 bg-gray-100">
            <span class="ml-2">tahun</span>
          </div>
        </div>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Pekerjaan</label>
        <input id="pekerjaan_ibu" name="pekerjaan_ibu" type="text" class="w-full border border-gray-300 rounded-md p-2">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Alamat</label>
        <textarea id="alamat_ibu" name="alamat_ibu" class="w-full border border-gray-300 rounded-md p-2" rows="3"></textarea>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Kewarganegaraan</label>
        <input id="kewarganegaraan_ibu" name="kewarganegaraan_ibu" type="text" class="w-full border border-gray-300 rounded-md p-2">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Kebangsaan</label>
        <input id="kebangsaan_ibu" name="kebangsaan_ibu" type="text" class="w-full border border-gray-300 rounded-md p-2">
      </div>

    </div>
  </div>


  <!-- DATA AYAH KANDUNG -->
  <div class="bg-gray-50 rounded-xl p-8">
    <h2 class="font-semibold text-gray-800 mb-6 uppercase">Data Ayah Kandung</h2>
    <div class="space-y-4">

      <div>
        <label class="block text-sm font-medium text-gray-700">NIK</label>
        <input id="nik_ayah" name="nik_ayah" type="text" class="w-full border border-gray-300 rounded-md p-2">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
        <input id="nama_ayah" name="nama_ayah" type="text" class="w-full border border-gray-300 rounded-md p-2">
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-end">
        <div>
          <label class="block text-sm font-medium text-gray-700">Tanggal Lahir</label>
          <input id="tgl_ayah" name="tgl_ayah" type="date" class="w-full border border-gray-300 rounded-md p-2">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Umur</label>
          <div class="flex items-center">
            <input id="umur_ayah" name="umur_ayah" type="number" readonly class="border border-gray-300 rounded-md p-2 w-24 bg-gray-100">
            <span class="ml-2">tahun</span>
          </div>
        </div>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Pekerjaan</label>
        <input id="pekerjaan_ayah" name="pekerjaan_ayah" type="text" class="w-full border border-gray-300 rounded-md p-2">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Alamat</label>
        <textarea id="alamat_ayah" name="alamat_ayah" class="w-full border border-gray-300 rounded-md p-2" rows="3"></textarea>
      </div>

    </div>
  </div>


  <!-- DATA SAKSI -->
  <div class="bg-gray-50 rounded-xl p-8">
    <h2 class="font-semibold text-gray-800 mb-6 uppercase">Data Saksi</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

      <!-- Saksi 1 -->
      <div class="space-y-4">
        <label class="block font-medium text-gray-700">Saksi 1</label>

        <div>
          <label class="block text-sm font-medium text-gray-700">NIK</label>
          <input id="nik_saksi1" name="nik_saksi1" type="text" class="w-full border border-gray-300 rounded-md p-2">
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
          <input id="nama_saksi1" name="nama_saksi1" type="text" class="w-full border border-gray-300 rounded-md p-2">
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Umur</label>
          <div class="flex items-center">
            <input id="umur_saksi1" name="umur_saksi1" type="number" readonly class="border border-gray-300 rounded-md p-2 w-24 bg-gray-100">
            <span class="ml-2">tahun</span>
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Alamat</label>
          <textarea id="alamat_saksi1" name="alamat_saksi1" class="w-full border border-gray-300 rounded-md p-2" rows="3"></textarea>
        </div>
      </div>

      <!-- Saksi 2 -->
      <div class="space-y-4">
        <label class="block font-medium text-gray-700">Saksi 2</label>

        <div>
          <label class="block text-sm font-medium text-gray-700">NIK</label>
          <input id="nik_saksi2" name="nik_saksi2" type="text" class="w-full border border-gray-300 rounded-md p-2">
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
          <input id="nama_saksi2" name="nama_saksi2" type="text" class="w-full border border-gray-300 rounded-md p-2">
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Umur</label>
          <div class="flex items-center">
            <input id="umur_saksi2" name="umur_saksi2" type="number" readonly class="border border-gray-300 rounded-md p-2 w-24 bg-gray-100">
            <span class="ml-2">tahun</span>
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Alamat</label>
          <textarea id="alamat_saksi2" name="alamat_saksi2" class="w-full border border-gray-300 rounded-md p-2" rows="3"></textarea>
        </div>
      </div>

    </div>
  </div>

  <!-- TOMBOL -->
  <div class="flex justify-center space-x-4">
    <button type="reset" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg shadow hover:bg-gray-300 transition">Batal</button>
    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg shadow hover:bg-blue-700 transition">Preview</button>
  </div>

</form>


{{-- SCRIPT AUTOFILL + UMUR --}}
<script>
function hitungUmur(tanggal) {
  if (!tanggal) return '';
  const tgl = new Date(tanggal);
  const now = new Date();
  let umur = now.getFullYear() - tgl.getFullYear();
  const bulan = now.getMonth() - tgl.getMonth();
  const hari = now.getDate() - tgl.getDate();
  if (bulan < 0 || (bulan === 0 && hari < 0)) umur--;
  return umur >= 0 ? umur : '';
}

function setupUmur(idTgl, idUmur) {
  const tgl = document.getElementById(idTgl);
  const umur = document.getElementById(idUmur);
  if (!tgl || !umur) return;
  tgl.addEventListener('change', () => umur.value = hitungUmur(tgl.value));
}

// Setup auto-calculate umur
setupUmur('tgl_anak', 'umur_anak');
setupUmur('tgl_ibu', 'umur_ibu');
setupUmur('tgl_ayah', 'umur_ayah');

// AUTOFILL
async function autoFillData(nikInputId, fieldMap) {
  const input = document.getElementById(nikInputId);
  if (!input) return;

  input.addEventListener('change', async function () {
    const nik = this.value.trim();
    if (!nik) return;

    try {
      const res = await fetch(`/kelahiran/cari/${nik}`);
      if (!res.ok) throw new Error('Data tidak ditemukan');
      const data = await res.json();

      for (const [fieldId, key] of Object.entries(fieldMap)) {
        const el = document.getElementById(fieldId);
        if (el) el.value = data[key] ?? data.kartu_keluarga?.[key] ?? '';
      }

      if (data.tanggal_lahir) {
        const tglInput = document.getElementById(fieldMap.tgl ?? `tgl_${nikInputId.split('_')[1]}`);
        if (tglInput) {
          tglInput.value = data.tanggal_lahir;
          tglInput.dispatchEvent(new Event('change'));
        }
      }

      if (data.kartu_keluarga) {
        const kk = data.kartu_keluarga;
        const noKkEl = document.getElementById('no_kk');
        const namaKKEl = document.getElementById('nama_kepala_keluarga');
        
        if (noKkEl) noKkEl.value = kk.no_kk ?? '';
        if (namaKKEl) namaKKEl.value = kk.nama_kepala_keluarga ?? kk.kepala_keluarga ?? kk.nama ?? '';
      }
    } catch (err) {
      alert(err.message);
    }
  });
}

autoFillData('nik_ibu', {
  nama_ibu: 'nama',
  tgl_ibu: 'tanggal_lahir',
  pekerjaan_ibu: 'pekerjaan',
  alamat_ibu: 'alamat',
  kewarganegaraan_ibu: 'kewarganegaraan',
  kebangsaan_ibu: 'kebangsaan'
});

autoFillData('nik_ayah', {
  nama_ayah: 'nama',
  tgl_ayah: 'tanggal_lahir',
  pekerjaan_ayah: 'pekerjaan',
  alamat_ayah: 'alamat'
});

autoFillData('nik_saksi1', {
  nama_saksi1: 'nama',
  alamat_saksi1: 'alamat'
});

autoFillData('nik_saksi2', {
  nama_saksi2: 'nama',
  alamat_saksi2: 'alamat'
});

// Auto-fill saksi umur from tanggal_lahir
['saksi1', 'saksi2'].forEach(saksi => {
  const nikInput = document.getElementById(`nik_${saksi}`);
  if (nikInput) {
    nikInput.addEventListener('change', async function() {
      const nik = this.value.trim();
      if (!nik) return;
      
      try {
        const res = await fetch(`/kelahiran/cari/${nik}`);
        if (!res.ok) return;
        const data = await res.json();
        
        if (data.tanggal_lahir) {
          const umurEl = document.getElementById(`umur_${saksi}`);
          if (umurEl) umurEl.value = hitungUmur(data.tanggal_lahir);
        }
      } catch (err) {
        // Silent fail untuk saksi
      }
    });
  }
});
</script>

@endsection