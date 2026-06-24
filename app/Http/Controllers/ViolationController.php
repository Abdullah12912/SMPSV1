<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\Violation;
use App\Models\ViolationType;
use Illuminate\Http\Request;

class ViolationController extends Controller
{
    /**
     * Display a listing of violations.
     */
    public function index(Request $request)
    {
        $query = Violation::with(['student', 'type']);

        // Search by student name
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        $violations = $query->orderBy('date', 'desc')->paginate(15)->withQueryString();

        return view('violation.index', compact('violations'));
    }

    /**
     * Show the form for creating a new violation log.
     */
    public function create()
    {
        $students = Santri::where('is_active', true)->orderBy('nama')->get();
        // Load only manual violation types to prevent manually selecting automatic triggers
        $types = ViolationType::where('is_automatic', false)->orderBy('name')->get();

        return view('violation.create', compact('students', 'types'));
    }

    /**
     * Store a newly created violation in database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'violation_type_id' => 'required|exists:violation_types,id',
            'date' => 'required|date',
            'notes' => 'required|string',
        ]);

        Violation::create([
            'santri_id' => $request->santri_id,
            'violation_type_id' => $request->violation_type_id,
            'date' => $request->date,
            'notes' => $request->notes,
        ]);

        return redirect()->route('violation.index')->with('success', 'Catatan pelanggaran berhasil disimpan.');
    }

    /**
     * Remove the specified violation.
     */
    public function destroy(Violation $violation)
    {
        $violation->delete();
        return redirect()->route('violation.index')->with('success', 'Catatan pelanggaran berhasil dihapus.');
    }
}
