<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\Halaqah;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HalaqahController extends Controller
{
    /**
     * Display the halaqah entry matrix.
     */
    public function index(Request $request)
    {
        $date = $request->input('date', Carbon::today()->format('Y-m-d'));
        $jenis = $request->input('jenis', 'Pagi'); // Pagi or Sore

        // Fetch active students
        $students = Santri::where('is_active', true)->orderBy('nama')->get();

        // Get existing halaqah entries for this date & jenis
        $entries = Halaqah::where('tanggal', $date)
            ->where('jenis', $jenis)
            ->get()
            ->keyBy('santri_id');

        return view('halaqah.index', compact('students', 'entries', 'date', 'jenis'));
    }

    /**
     * Store or update a single halaqah entry.
     */
    public function store(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'jenis' => 'required|in:Pagi,Sore',
            'tanggal' => 'required|date',
            'ziyadah_pages' => 'required|numeric|min:0',
            'murajaah_pages' => 'required|numeric|min:0',
            'catatan' => 'nullable|string|max:255',
        ]);

        $entry = Halaqah::updateOrCreate(
            [
                'santri_id' => $request->santri_id,
                'jenis' => $request->jenis,
                'tanggal' => $request->tanggal,
            ],
            [
                'ziyadah_pages' => $request->ziyadah_pages,
                'murajaah_pages' => $request->murajaah_pages,
                'catatan' => $request->catatan,
                'musyrif_id' => auth()->id(),
            ]
        );

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Setoran hafalan berhasil disimpan.',
                'entry' => $entry
            ]);
        }

        return redirect()->back()->with('success', 'Setoran hafalan berhasil disimpan.');
    }
}
