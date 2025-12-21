<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DomisiliController extends Controller
{
    public function preview(Request $request, $jenis)
    {
        // Semua input dari form
        $data = $request->all();

        // Kirim ke view siap print
        return view('surat.preview', [
            'jenis' => $jenis,
            'data' => $data
        ]);
    }
}
