<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KartuKeluarga;
use App\Models\Penduduk;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard utama.
     */
    public function index()
    {
        $totalKK = KartuKeluarga::count();
        $totalPenduduk = Penduduk::count();

        return view('dashboard.index', compact('totalKK', 'totalPenduduk'));
    }

    public function formKematian()
    {
        return view('surat.kematian');
    }

    public function formKelahiran()
    {
        return view('dashboard.surat.kelahiran');
    }

    public function formDomisili()
    {
        return view('dashboard.surat.domisili');
    }

    public function formPernikahan()
    {
        return view('dashboard.surat.pernikahan');
    }

    public function formUpdate()
    {
        return view('dashboard.surat.update');
    }

    /**
     * Tampilkan daftar semua KK.
     */
    public function kartuKeluarga()
    {
        $kk = KartuKeluarga::withCount('penduduk')->paginate(10);
        return view('dashboard.kartu_keluarga', compact('kk'));
    }

    /**
     * Tampilkan daftar semua penduduk.
     */
    public function penduduk()
    {
        $penduduk = Penduduk::with('kartuKeluarga')->paginate(10);
        return view('dashboard.penduduk', compact('penduduk'));
    }

    /**
     * Cari penduduk berdasarkan NIK (auto-fill form surat).
     */
    public function cariPenduduk($nik)
    {
        $data = Penduduk::with('kartuKeluarga')->where('nik', $nik)->first();

        if (!$data) {
            return response()->json(['message' => 'Data penduduk tidak ditemukan'], 404);
        }

        return response()->json($data);
    }
}
