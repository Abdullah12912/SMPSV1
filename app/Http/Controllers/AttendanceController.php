<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Violation;
use App\Models\ViolationType;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    /**
     * Update the attendance status of a single student.
     */
    public function updateStatus(Request $request, Attendance $attendance)
    {
        $request->validate([
            'status' => 'required|in:Hadir,Terlambat,Izin,Sakit,Bolos',
        ]);

        $oldStatus = $attendance->status;
        $newStatus = $request->status;

        if ($oldStatus !== $newStatus) {
            $attendance->update([
                'status' => $newStatus,
                'musyrif_id' => auth()->id(),
            ]);

            // Handle automatic violation triggers based on status changes
            $this->handleAutomaticViolation($attendance, $newStatus);
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Absensi berhasil diperbarui.',
            ]);
        }

        return redirect()->back()->with('success', 'Absensi berhasil diperbarui.');
    }

    /**
     * Helper to create or remove automatic violations based on attendance status.
     */
    private function handleAutomaticViolation(Attendance $attendance, string $status)
    {
        // 1. Always clear existing automatic violations linked to this specific attendance log first
        Violation::where('attendance_id', $attendance->id)->delete();

        // 2. Add automatic violation if marked as Bolos or Terlambat
        if ($status === 'Bolos' || $status === 'Terlambat') {
            $typeName = $status === 'Bolos' ? 'Bolos Kegiatan' : 'Terlambat Kegiatan';
            $violationType = ViolationType::where('name', $typeName)->first();

            if ($violationType) {
                Violation::create([
                    'santri_id' => $attendance->santri_id,
                    'violation_type_id' => $violationType->id,
                    'date' => $attendance->session->date,
                    'notes' => "Dipicu otomatis dari absensi sesi: " . ($attendance->session->template->name ?? 'Kegiatan') . " ({$status})",
                    'attendance_id' => $attendance->id,
                ]);
            }
        }
    }
}
