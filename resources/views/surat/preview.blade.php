@extends('layouts.form')

@section('title', 'Preview Surat Keterangan Kematian')

@section('content')
<div class="container my-5">
    <div class="bg-gray-100 p-4 rounded-3 shadow-sm">
        {{-- Tombol kembali --}}
        <div class="mb-3">
            <a href="{{ url()->previous() }}" class="btn btn-secondary px-4">&larr; Kembali</a>
        </div>

        {{-- Kertas surat --}}
        <div id="print-area" class="bg-white p-5 rounded-4 shadow-sm border mx-auto" style="max-width:800px;">

            {{-- KOP SURAT --}}
            <div class="text-center mb-4">
                <h5 class="fw-bold mb-0">{{ strtoupper($desa ?? 'PEMERINTAH DESA ...') }}</h5>
                <p class="mb-0 text-muted">{{ $alamat_desa ?? 'Alamat Desa, Telp, Website/Email' }}</p>
                <div class="mt-2 border-top border-3 border-dark"></div>
                <div class="border-top border-dark mt-1 mb-3"></div>
                <h5 class="fw-bold text-decoration-underline mt-3">SURAT KETERANGAN KEMATIAN</h5>
                <p class="mb-4">Nomor: {{ $nomor ?? '.../.../.../...' }}</p>
            </div>

            {{-- Bagian isi --}}
            <div class="p-4 bg-light rounded-3 border">

                {{-- JENAZAH --}}
                <h6 class="fw-bold mb-3 text-center">Jenazah</h6>
                <table class="w-100 mb-4">
                    <tr><td style="width:35%">NIK</td><td>: {{ $data['jenazah']['nik'] ?? '' }}</td></tr>
                    <tr><td>Nama Lengkap</td><td>: {{ $data['jenazah']['nama'] ?? '' }}</td></tr>
                    <tr><td>Jenis Kelamin</td><td>: {{ $data['jenazah']['jenis_kelamin'] ?? '' }}</td></tr>
                    <tr><td>Tempat, Tanggal Lahir</td><td>: {{ ($data['jenazah']['tempat_lahir'] ?? '') . ', ' . ($data['jenazah']['tanggal_lahir'] ?? '') }}</td></tr>
                    <tr><td>Agama</td><td>: {{ $data['jenazah']['agama'] ?? '' }}</td></tr>
                    <tr><td>Pekerjaan</td><td>: {{ $data['jenazah']['pekerjaan'] ?? '' }}</td></tr>
                    <tr><td>Alamat</td><td>: {{ $data['jenazah']['alamat'] ?? '' }}</td></tr>
                    <tr><td>Hari / Tanggal Kematian</td><td>: {{ $data['hari_kematian'] ?? '' }} / {{ $data['tanggal_kematian'] ?? '' }}</td></tr>
                    <tr><td>Pukul</td><td>: {{ $data['pukul'] ?? '' }}</td></tr>
                    <tr><td>Sebab Kematian</td><td>: {{ $data['sebab'] ?? '' }}</td></tr>
                    <tr><td>Tempat Kematian</td><td>: {{ $data['tempat_kematian'] ?? '' }}</td></tr>
                    <tr><td>Yang Menerangkan</td><td>: {{ $data['yang_menerangkan'] ?? '' }}</td></tr>
                </table>

                {{-- AYAH --}}
                <h6 class="fw-bold mb-2">Ayah</h6>
                <table class="w-100 mb-4">
                    <tr><td style="width:35%">NIK</td><td>: {{ $data['ayah']['nik'] ?? '' }}</td></tr>
                    <tr><td>Nama Lengkap</td><td>: {{ $data['ayah']['nama'] ?? '' }}</td></tr>
                    <tr><td>Tanggal Lahir</td><td>: {{ $data['ayah']['tanggal_lahir'] ?? '' }}</td></tr>
                    <tr><td>Pekerjaan</td><td>: {{ $data['ayah']['pekerjaan'] ?? '' }}</td></tr>
                    <tr><td>Alamat</td><td>: {{ $data['ayah']['alamat'] ?? '' }}</td></tr>
                </table>

                {{-- IBU --}}
                <h6 class="fw-bold mb-2">Ibu</h6>
                <table class="w-100 mb-4">
                    <tr><td style="width:35%">NIK</td><td>: {{ $data['ibu']['nik'] ?? '' }}</td></tr>
                    <tr><td>Nama Lengkap</td><td>: {{ $data['ibu']['nama'] ?? '' }}</td></tr>
                    <tr><td>Tanggal Lahir</td><td>: {{ $data['ibu']['tanggal_lahir'] ?? '' }}</td></tr>
                    <tr><td>Pekerjaan</td><td>: {{ $data['ibu']['pekerjaan'] ?? '' }}</td></tr>
                    <tr><td>Alamat</td><td>: {{ $data['ibu']['alamat'] ?? '' }}</td></tr>
                </table>

                {{-- PELAPOR --}}
                <h6 class="fw-bold mb-2">Pelapor</h6>
                <table class="w-100 mb-4">
                    <tr><td style="width:35%">NIK</td><td>: {{ $data['pelapor']['nik'] ?? '' }}</td></tr>
                    <tr><td>Nama Lengkap</td><td>: {{ $data['pelapor']['nama'] ?? '' }}</td></tr>
                    <tr><td>Tanggal Lahir</td><td>: {{ $data['pelapor']['tanggal_lahir'] ?? '' }}</td></tr>
                    <tr><td>Pekerjaan</td><td>: {{ $data['pelapor']['pekerjaan'] ?? '' }}</td></tr>
                    <tr><td>Alamat</td><td>: {{ $data['pelapor']['alamat'] ?? '' }}</td></tr>
                </table>

                {{-- SAKSI I --}}
                <h6 class="fw-bold mb-2">Saksi I</h6>
                <table class="w-100 mb-4">
                    <tr><td style="width:35%">NIK</td><td>: {{ $data['saksi1']['nik'] ?? '' }}</td></tr>
                    <tr><td>Nama Lengkap</td><td>: {{ $data['saksi1']['nama'] ?? '' }}</td></tr>
                    <tr><td>Tanggal Lahir</td><td>: {{ $data['saksi1']['tanggal_lahir'] ?? '' }}</td></tr>
                    <tr><td>Pekerjaan</td><td>: {{ $data['saksi1']['pekerjaan'] ?? '' }}</td></tr>
                    <tr><td>Alamat</td><td>: {{ $data['saksi1']['alamat'] ?? '' }}</td></tr>
                </table>

                {{-- SAKSI II --}}
                <h6 class="fw-bold mb-2">Saksi II</h6>
                <table class="w-100 mb-4">
                    <tr><td style="width:35%">NIK</td><td>: {{ $data['saksi2']['nik'] ?? '' }}</td></tr>
                    <tr><td>Nama Lengkap</td><td>: {{ $data['saksi2']['nama'] ?? '' }}</td></tr>
                    <tr><td>Tanggal Lahir</td><td>: {{ $data['saksi2']['tanggal_lahir'] ?? '' }}</td></tr>
                    <tr><td>Pekerjaan</td><td>: {{ $data['saksi2']['pekerjaan'] ?? '' }}</td></tr>
                    <tr><td>Alamat</td><td>: {{ $data['saksi2']['alamat'] ?? '' }}</td></tr>
                </table>

                {{-- TANDA TANGAN --}}
                <div class="text-end mt-5">
                    <p>{{ $desa ?? 'Sleman' }}, {{ $tanggal_surat ?? now()->translatedFormat('d F Y') }}</p>
                    <p class="mb-0">Kepala Desa</p>
                    <br><br><br>
                    <p class="fw-bold text-decoration-underline mb-0">{{ $kepala_desa ?? 'Nama Kepala Desa' }}</p>
                </div>
            </div>
        </div>

{{-- Tombol bawah --}}
<div class="text-center mt-4">
    {{-- Tombol kembali ke form --}}
    <a href="{{ url('surat/kematian') }}" class="btn btn-secondary px-4">
        &larr; Kembali ke Form
    </a>

    {{-- Tombol batal ke dashboard --}}
    <a href="{{ url('dashboard') }}" class="btn btn-danger px-4">
        Batal ke Dashboard
    </a>

    <!-- {{-- Tombol Download PDF --}}
    <form action="{{ route('surat.download', ['jenis' => 'kematian']) }}" method="POST" style="display:inline;">
        @csrf
        @foreach ($data as $key => $value)
            @if(is_array($value))
                @foreach($value as $subKey => $subValue)
                    <input type="hidden" name="{{ $key }}[{{ $subKey }}]" value="{{ $subValue }}">
                @endforeach
            @else
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endif
        @endforeach
        <button type="submit" class="btn btn-primary px-4">Download PDF</button>
    </form> -->

    {{-- Tombol Print --}}
    <button onclick="printSurat()" class="btn btn-success px-4">Print Langsung</button>
</div>

    </div>
</div>

{{-- Script untuk Print --}}
<script>
function printSurat() {
    var printContents = document.getElementById("print-area").innerHTML;
    var originalContents = document.body.innerHTML;
    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
    location.reload();
}
</script>
@endsection
