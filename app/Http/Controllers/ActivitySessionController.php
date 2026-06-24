<?php

namespace App\Http\Controllers;

use App\Models\ActivitySession;
use App\Models\ActivityTemplate;
use App\Models\Santri;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ActivitySessionController extends Controller
{
    /**
     * Display a listing of the sessions.
     */
    public function index(Request $request)
    {
        $date = $request->input('date', Carbon::today()->format('Y-m-d'));
        
        $sessions = ActivitySession::where('date', $date)
            ->with(['template', 'attendances'])
            ->withCount('attendances')
            ->get();

        $templates = ActivityTemplate::orderBy('name')->get();

        return view('session.index', compact('sessions', 'templates', 'date'));
    }

    /**
     * Store a newly created session and auto-populate attendance.
     */
    public function store(Request $request)
    {
        $request->validate([
            'activity_template_id' => 'required|exists:activity_templates,id',
            'date' => 'required|date',
            'notes' => 'nullable|string|max:255',
        ]);

        // Find or create session
        $session = ActivitySession::where('activity_template_id', $request->activity_template_id)
            ->where('date', $request->date)
            ->first();

        $isNew = false;

        if (!$session) {
            $session = ActivitySession::create([
                'activity_template_id' => $request->activity_template_id,
                'date' => $request->date,
                'notes' => $request->notes,
            ]);
            $isNew = true;
        }

        // Auto-populate active students as "Hadir" by default if they don't have attendance logged
        $activeStudents = Santri::where('is_active', true)->get();
        foreach ($activeStudents as $student) {
            Attendance::firstOrCreate(
                [
                    'activity_session_id' => $session->id,
                    'santri_id' => $student->id,
                ],
                [
                    'status' => 'Hadir',
                    'musyrif_id' => auth()->id(),
                ]
            );
        }

        $message = $isNew ? 'Sesi kegiatan baru berhasil dibuka dengan absensi bawaan (Hadir).' : 'Sesi kegiatan sudah ada, diarahkan ke lembar absensi.';

        return redirect()->route('session.show', $session->id)->with('success', $message);
    }

    /**
     * Display the session attendance sheet (Mobile First).
     */
    public function show(ActivitySession $session)
    {
        $session->load(['template', 'attendances.student']);
        
        // Sort attendances by student name
        $attendances = $session->attendances->sortBy(function ($att) {
            return $att->student->nama ?? '';
        });

        return view('session.show', compact('session', 'attendances'));
    }
}
