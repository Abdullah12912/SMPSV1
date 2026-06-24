<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\KasusPembinaan;
use App\Models\LogPembinaan;
use Illuminate\Http\Request;

class KasusPembinaanController extends Controller
{
    /**
     * Display a listing of counseling cases.
     */
    public function index(Request $request)
    {
        $status = $request->input('status', 'Aktif');

        $cases = KasusPembinaan::where('status', $status)
            ->with(['student', 'logs'])
            ->orderBy('updated_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('pembinaan.index', compact('cases', 'status'));
    }

    /**
     * Show the form for creating a new counseling case.
     */
    public function create(Request $request)
    {
        $students = Santri::where('is_active', true)->orderBy('nama')->get();
        $selectedStudentId = $request->input('santri_id'); // Optional prepopulated student

        return view('pembinaan.create', compact('students', 'selectedStudentId'));
    }

    /**
     * Store a newly created case in database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'judul_kasus' => 'required|string|max:255',
            'permasalahan' => 'required|string',
        ]);

        $case = KasusPembinaan::create([
            'santri_id' => $request->santri_id,
            'judul_kasus' => $request->judul_kasus,
            'permasalahan' => $request->permasalahan,
            'status' => 'Aktif',
        ]);

        return redirect()->route('pembinaan.show', $case->id)->with('success', 'Kasus pembinaan baru berhasil dibuka.');
    }

    /**
     * Display details of a specific case with logs.
     */
    public function show(KasusPembinaan $pembinaan)
    {
        $pembinaan->load(['student', 'logs' => function ($q) {
            $q->orderBy('tanggal', 'desc');
        }]);

        return view('pembinaan.show', compact('pembinaan'));
    }

    /**
     * Update the case status or information.
     */
    public function update(Request $request, KasusPembinaan $pembinaan)
    {
        $request->validate([
            'status' => 'required|in:Aktif,Monitoring,Ditutup',
            'judul_kasus' => 'required|string|max:255',
            'permasalahan' => 'required|string',
        ]);

        $pembinaan->update([
            'status' => $request->status,
            'judul_kasus' => $request->judul_kasus,
            'permasalahan' => $request->permasalahan,
        ]);

        return redirect()->route('pembinaan.show', $pembinaan->id)->with('success', 'Detail kasus berhasil diperbarui.');
    }

    /**
     * Append a counseling log (tindakan & hasil) to the case.
     */
    public function storeLog(Request $request, $id)
    {
        $case = KasusPembinaan::findOrFail($id);

        $request->validate([
            'tanggal' => 'required|date',
            'tindakan' => 'required|string',
            'hasil' => 'required|string',
        ]);

        LogPembinaan::create([
            'kasus_pembinaan_id' => $case->id,
            'tanggal' => $request->tanggal,
            'tindakan' => $request->tindakan,
            'hasil' => $request->hasil,
        ]);

        // Touch the updated_at timestamp on the case to bring it to top of list
        $case->touch();

        return redirect()->route('pembinaan.show', $case->id)->with('success', 'Catatan tindakan pembinaan berhasil ditambahkan.');
    }
}
