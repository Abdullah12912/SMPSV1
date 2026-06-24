<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\Perizinan;
use Illuminate\Http\Request;

class PerizinanController extends Controller
{
    /**
     * Display a listing of permissions.
     */
    public function index(Request $request)
    {
        $status = $request->input('status', 'Pending');

        $perizinans = Perizinan::where('status', $status)
            ->with(['student', 'approver'])
            ->orderBy('tanggal_mulai', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('perizinan.index', compact('perizinans', 'status'));
    }

    /**
     * Show the form for creating a new permission request.
     */
    public function create()
    {
        $students = Santri::where('is_active', true)->orderBy('nama')->get();
        return view('perizinan.create', compact('students'));
    }

    /**
     * Store a newly created permission in database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'jenis' => 'required|in:Izin Pulang,Izin Sakit,Izin Kegiatan Sekolah,Izin Keluarga',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'alasan' => 'required|string',
        ]);

        Perizinan::create([
            'santri_id' => $request->santri_id,
            'jenis' => $request->jenis,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'alasan' => $request->alasan,
            'status' => 'Pending',
        ]);

        return redirect()->route('perizinan.index')->with('success', 'Permohonan izin berhasil diajukan.');
    }

    /**
     * Approve the leave request.
     */
    public function approve(Perizinan $perizinan)
    {
        $perizinan->update([
            'status' => 'Disetujui',
            'approved_by' => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'Permohonan izin berhasil disetujui.');
    }

    /**
     * Reject the leave request.
     */
    public function reject(Perizinan $perizinan)
    {
        $perizinan->update([
            'status' => 'Ditolak',
            'approved_by' => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'Permohonan izin berhasil ditolak.');
    }
}
