@extends('layouts.app')

@section('title', 'Dashboard Admin - Kelurahan')

@section('content')
  <!-- Judul Dashboard -->
  <section class="text-center mb-10">
    <h2 class="text-4xl font-bold text-gray-800">Dashboard</h2>
    <p class="text-gray-500 mt-2">Pilih jenis surat yang ingin Anda buat</p>
  </section>

  <!-- Grid Menu Surat -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
    @php
        $suratList = [
            ['kode' => 'kematian', 'nama' => 'Surat Keterangan Kematian', 'color' => 'red-600', 'desc' => 'Catat laporan kematian warga secara resmi.'],
            ['kode' => 'kelahiran', 'nama' => 'Surat Keterangan Kelahiran', 'color' => 'sky-500', 'desc' => 'Input data kelahiran warga kelurahan.'],
            ['kode' => 'domisili', 'nama' => 'Surat Keterangan Domisili', 'color' => 'indigo-600', 'desc' => 'Ajukan surat domisili warga.'],
            ['kode' => 'pernikahan', 'nama' => 'Surat Keterangan Pernikahan', 'color' => 'yellow-500', 'desc' => 'Input dan verifikasi data pernikahan.'],
            ['kode' => 'update', 'nama' => 'Update Data Penduduk', 'color' => 'gray-600', 'desc' => 'Perbarui data kependudukan warga.'],
        ];

        $routeNames = [
            'kematian' => 'dashboard.surat.kematian',
            'kelahiran' => 'dashboard.surat.kelahiran',
            'domisili' => 'dashboard.surat.domisili',
            'pernikahan' => 'dashboard.surat.pernikahan',
            'update' => 'dashboard.surat.update',
        ];
    @endphp

    @foreach ($suratList as $surat)
      <a href="{{ route($routeNames[$surat['kode']]) }}"
         class="bg-white border-t-4 border-{{ $surat['color'] }} rounded-xl shadow-md hover:shadow-lg hover:-translate-y-1 transition transform p-6 w-64 text-center">
        <h3 class="text-lg font-semibold text-{{ $surat['color'] }} mb-2">{{ $surat['nama'] }}</h3>
        <p class="text-sm text-gray-500">{{ $surat['desc'] }}</p>
      </a>
    @endforeach
  </div>
@endsection
