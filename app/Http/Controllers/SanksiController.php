<?php

namespace App\Http\Controllers;

use App\Models\Sanksi;
use App\Models\Violation;
use Illuminate\Http\Request;

class SanksiController extends Controller
{
    /**
     * Store a newly created punishment in database and resolve outstanding active violations.
     */
    public function store(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'kategori' => 'required|in:Ringan,Sedang,Pemanggilan Wali',
            'tanggal' => 'required|date',
            'keterangan' => 'required|string',
        ]);

        // 1. Create Sanksi
        $sanksi = Sanksi::create([
            'santri_id' => $request->santri_id,
            'kategori' => $request->kategori,
            'tanggal' => $request->tanggal,
            'keterangan' => $request->keterangan,
            'musyrif_id' => auth()->id(),
        ]);

        // 2. Resolve outstanding violations
        Violation::where('santri_id', $request->santri_id)
            ->whereNull('sanksi_id')
            ->update(['sanksi_id' => $sanksi->id]);

        return redirect()->back()->with('success', 'Sanksi berhasil dijatuhkan dan poin aktif telah di-reset.');
    }
}
