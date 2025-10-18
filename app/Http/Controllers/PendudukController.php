<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PendudukController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $query = DB::table('penduduk')
            ->join('kk', 'penduduk.no_kk', '=', 'kk.no_kk')
            ->select(
                'penduduk.*',
                'kk.dusun',
                'kk.rw',
                'kk.rt'
            );

        if ($search) {
            $query->where('penduduk.nik', 'like', "%{$search}%")
                  ->orWhere('penduduk.no_kk', 'like', "%{$search}%");
        }

        $penduduk = $query->orderBy('penduduk.nama')->paginate(15);

        return view('penduduk.index', compact('penduduk', 'search'));
    }
}
