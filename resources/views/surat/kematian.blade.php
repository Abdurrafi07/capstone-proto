@extends('layouts.app')

@section('title', 'Surat Keterangan Kematian')

@section('content')
<div class="container mt-4">
    <h2 class="fw-bold mb-4 text-danger">🕯️ Surat Keterangan Kematian</h2>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">

            {{-- Mulai form di sini --}}
            <form action="{{ route('surat.preview') }}" method="POST">
                @csrf
                <input type="hidden" name="jenis" value="kematian">

                {{-- Data Jenazah --}}
                <h5 class="fw-semibold mb-3">Data Jenazah</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="nik_jenazah" class="form-label">NIK Jenazah</label>
                        <input type="text" name="nik_jenazah" id="nik_jenazah" class="form-control" placeholder="Masukkan NIK">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" id="nama" class="form-control" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Nomor KK</label>
                        <input type="text" name="no_kk" id="no_kk" class="form-control" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Jenis Kelamin</label>
                        <input type="text" name="jenis_kelamin" id="jenis_kelamin" class="form-control" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="text" name="tanggal_lahir" id="tanggal_lahir" class="form-control" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Agama</label>
                        <input type="text" name="agama" id="agama" class="form-control" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Pekerjaan</label>
                        <input type="text" name="pekerjaan" id="pekerjaan" class="form-control" readonly>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="alamat" id="alamat" class="form-control" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Anak ke-</label>
                        <input type="number" name="anak_ke" id="anak_ke" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Kematian</label>
                        <input type="date" name="tanggal_kematian" id="tanggal_kematian" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Pukul</label>
                        <input type="time" name="pukul" id="pukul" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Sebab Kematian</label>
                        <input type="text" name="sebab" id="sebab" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tempat Kematian</label>
                        <input type="text" name="tempat_kematian" id="tempat_kematian" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Yang Menerangkan</label>
                        <input type="text" name="yang_menerangkan" id="yang_menerangkan" class="form-control">
                    </div>
                </div>

                <hr class="my-4">

                {{-- Data Orang Tua --}}
                <h5 class="fw-semibold mb-3">Data Orang Tua</h5>
                <div class="row g-3">
                    {{-- Ayah --}}
                    <div class="col-md-6">
                        <label class="form-label">NIK Ayah</label>
                        <input type="text" name="nik_ayah" id="nik_ayah" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Ayah</label>
                        <input type="text" name="nama_ayah" id="nama_ayah" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Lahir Ayah</label>
                        <input type="date" name="tgl_ayah" id="tgl_ayah" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Pekerjaan Ayah</label>
                        <input type="text" name="pekerjaan_ayah" id="pekerjaan_ayah" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Alamat Ayah</label>
                        <input type="text" name="alamat_ayah" id="alamat_ayah" class="form-control">
                    </div>

                    {{-- Ibu --}}
                    <div class="col-md-6">
                        <label class="form-label">NIK Ibu</label>
                        <input type="text" name="nik_ibu" id="nik_ibu" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Ibu</label>
                        <input type="text" name="nama_ibu" id="nama_ibu" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Lahir Ibu</label>
                        <input type="date" name="tgl_ibu" id="tgl_ibu" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Pekerjaan Ibu</label>
                        <input type="text" name="pekerjaan_ibu" id="pekerjaan_ibu" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Alamat Ibu</label>
                        <input type="text" name="alamat_ibu" id="alamat_ibu" class="form-control">
                    </div>
                </div>

                <hr class="my-4">

                {{-- Data Pelapor --}}
                <h5 class="fw-semibold mb-3">Data Pelapor</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">NIK Pelapor</label>
                        <input type="text" name="nik_pelapor" id="nik_pelapor" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Pelapor</label>
                        <input type="text" name="nama_pelapor" id="nama_pelapor" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Lahir Pelapor</label>
                        <input type="date" name="tgl_pelapor" id="tgl_pelapor" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Pekerjaan Pelapor</label>
                        <input type="text" name="pekerjaan_pelapor" id="pekerjaan_pelapor" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Alamat Pelapor</label>
                        <input type="text" name="alamat_pelapor" id="alamat_pelapor" class="form-control">
                    </div>
                </div>

                <hr class="my-4">

                {{-- Data Saksi --}}
                <h5 class="fw-semibold mb-3">Data Saksi</h5>
                <div class="row g-3">
                    {{-- Saksi 1 --}}
                    <div class="col-md-6">
                        <label class="form-label">NIK Saksi 1</label>
                        <input type="text" name="nik_saksi1" id="nik_saksi1" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Saksi 1</label>
                        <input type="text" name="nama_saksi1" id="nama_saksi1" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Lahir Saksi 1</label>
                        <input type="date" name="tgl_saksi1" id="tgl_saksi1" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Pekerjaan Saksi 1</label>
                        <input type="text" name="pekerjaan_saksi1" id="pekerjaan_saksi1" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Alamat Saksi 1</label>
                        <input type="text" name="alamat_saksi1" id="alamat_saksi1" class="form-control">
                    </div>

                    {{-- Saksi 2 --}}
                    <div class="col-md-6">
                        <label class="form-label">NIK Saksi 2</label>
                        <input type="text" name="nik_saksi2" id="nik_saksi2" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Saksi 2</label>
                        <input type="text" name="nama_saksi2" id="nama_saksi2" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Lahir Saksi 2</label>
                        <input type="date" name="tgl_saksi2" id="tgl_saksi2" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Pekerjaan Saksi 2</label>
                        <input type="text" name="pekerjaan_saksi2" id="pekerjaan_saksi2" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Alamat Saksi 2</label>
                        <input type="text" name="alamat_saksi2" id="alamat_saksi2" class="form-control">
                    </div>
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-danger px-4">Preview Surat</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Script Auto Fill --}}
<script>
function autoFillData(nikInputId, fieldMap) {
    document.getElementById(nikInputId).addEventListener('change', function() {
        let nik = this.value.trim();
        if (!nik) return;
        fetch(`/api/penduduk/${nik}`)
            .then(res => {
                if (!res.ok) throw new Error('Data tidak ditemukan');
                return res.json();
            })
            .then(data => {
                for (const [fieldId, value] of Object.entries(fieldMap)) {
                    const el = document.getElementById(fieldId);
                    if (el) el.value = data[value] ?? data.kartu_keluarga?.[value] ?? '';
                }
            })
            .catch(err => alert(err.message));
    });
}

// Auto-fill semua bagian
autoFillData('nik_jenazah', {
    nama: 'nama', no_kk: 'no_kk', jenis_kelamin: 'jenis_kelamin', tempat_lahir: 'tempat_lahir',
    tanggal_lahir: 'tanggal_lahir', agama: 'agama', pekerjaan: 'pekerjaan', alamat: 'alamat'
});
autoFillData('nik_ayah', {
    nama_ayah: 'nama', tgl_ayah: 'tanggal_lahir', pekerjaan_ayah: 'pekerjaan', alamat_ayah: 'alamat'
});
autoFillData('nik_ibu', {
    nama_ibu: 'nama', tgl_ibu: 'tanggal_lahir', pekerjaan_ibu: 'pekerjaan', alamat_ibu: 'alamat'
});
autoFillData('nik_pelapor', {
    nama_pelapor: 'nama', tgl_pelapor: 'tanggal_lahir', pekerjaan_pelapor: 'pekerjaan', alamat_pelapor: 'alamat'
});
autoFillData('nik_saksi1', {
    nama_saksi1: 'nama', tgl_saksi1: 'tanggal_lahir', pekerjaan_saksi1: 'pekerjaan', alamat_saksi1: 'alamat'
});
autoFillData('nik_saksi2', {
    nama_saksi2: 'nama', tgl_saksi2: 'tanggal_lahir', pekerjaan_saksi2: 'pekerjaan', alamat_saksi2: 'alamat'
});
</script>
@endsection
