<?php

namespace App\Services;

use App\Models\Santri;
use App\Models\ActivitySession;
use App\Models\Attendance;
use App\Models\Halaqah;
use App\Models\Violation;
use App\Models\KasusPembinaan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SdiService
{
    /**
     * Calculate SDI scores for a student on a rolling 30-day window.
     */
    public function calculate(Santri $student, ?Carbon $date = null): array
    {
        $date = $date ?: Carbon::today();
        $startDate = $date->copy()->subDays(29); // 30 days rolling (inclusive of today)

        $ibadah = $this->calculateIbadah($student, $startDate, $date);
        $tahfidz = $this->calculateTahfidz($student, $startDate, $date);
        $disiplin = $this->calculateDisiplin($student, $startDate, $date);
        $pembinaan = $this->calculatePembinaan($student);

        $sdi = ($ibadah['score'] * 0.35) + 
               ($tahfidz['score'] * 0.25) + 
               ($disiplin['score'] * 0.30) + 
               ($pembinaan['score'] * 0.10);

        $sdi = round($sdi, 1);

        $alerts = $this->determineAlerts($student, $sdi, $startDate, $date);
        $disciplinePointsData = $this->getActiveDisciplinePointsData($student);

        return [
            'sdi' => $sdi,
            'ibadah' => $ibadah,
            'tahfidz' => $tahfidz,
            'disiplin' => $disiplin,
            'pembinaan' => $pembinaan,
            'alert_merah' => $alerts['red'],
            'alert_kuning' => $alerts['yellow'],
            'alert_status' => $alerts['status'], // 'Merah', 'Kuning', 'Aman'
            'discipline_points_data' => $disciplinePointsData,
        ];
    }

    /**
     * Pilar A: Ibadah (35%)
     */
    private function calculateIbadah(Santri $student, Carbon $startDate, Carbon $endDate): array
    {
        // Get all sessions in past 30 days for mandatory activity templates
        $sessionIds = ActivitySession::whereBetween('date', [$startDate->format('Y-m-d 00:00:00'), $endDate->format('Y-m-d 23:59:59')])
            ->whereHas('template', function ($query) {
                $query->where('is_mandatory', true);
            })
            ->pluck('id');

        $totalSessions = $sessionIds->count();

        if ($totalSessions === 0) {
            return ['score' => 100.0, 'hadir' => 0, 'terlambat' => 0, 'bolos' => 0, 'izin' => 0, 'sakit' => 0, 'total' => 0];
        }

        // Get attendances for these sessions
        $attendances = Attendance::whereIn('activity_session_id', $sessionIds)
            ->where('santri_id', $student->id)
            ->get();

        $hadir = $attendances->where('status', 'Hadir')->count();
        $terlambat = $attendances->where('status', 'Terlambat')->count();
        $bolos = $attendances->where('status', 'Bolos')->count();
        $izin = $attendances->where('status', 'Izin')->count();
        $sakit = $attendances->where('status', 'Sakit')->count();

        // Izin and Sakit do not penalize, we exclude them from the denominator
        $eligibleSessions = $totalSessions - ($izin + $sakit);

        if ($eligibleSessions <= 0) {
            $score = 100.0;
        } else {
            $score = (($hadir + $terlambat) / $eligibleSessions) * 100;
        }

        return [
            'score' => round(min($score, 100.0), 1),
            'hadir' => $hadir,
            'terlambat' => $terlambat,
            'bolos' => $bolos,
            'izin' => $izin,
            'sakit' => $sakit,
            'total' => $totalSessions,
        ];
    }

    /**
     * Pilar B: Tahfidz (25%)
     */
    private function calculateTahfidz(Santri $student, Carbon $startDate, Carbon $endDate): array
    {
        // Sum pages grouped by date to avoid double counting multiple sessions in a single day
        $dailyHalaqah = Halaqah::where('santri_id', $student->id)
            ->whereBetween('tanggal', [$startDate->format('Y-m-d 00:00:00'), $endDate->format('Y-m-d 23:59:59')])
            ->select('tanggal', DB::raw('SUM(ziyadah_pages) as ziyadah'), DB::raw('SUM(murajaah_pages) as murajaah'))
            ->groupBy('tanggal')
            ->get();

        $sumZiyadah = $dailyHalaqah->sum('ziyadah');
        $sumMurajaah = $dailyHalaqah->sum('murajaah');

        // Target daily rolling is over the 30-day window
        $avgZiyadah = $sumZiyadah / 30;
        $avgMurajaah = $sumMurajaah / 30;

        $targetZiyadah = (float) $student->target_ziyadah_harian;
        $targetMurajaah = (float) $student->target_murajaah_harian;

        $ziyadahRatio = $targetZiyadah > 0 ? min($avgZiyadah / $targetZiyadah, 1.0) : 1.0;
        $murajaahRatio = $targetMurajaah > 0 ? min($avgMurajaah / $targetMurajaah, 1.0) : 1.0;

        $score = ($ziyadahRatio * 0.6 + $murajaahRatio * 0.4) * 100;

        return [
            'score' => round($score, 1),
            'avg_ziyadah' => round($avgZiyadah, 2),
            'avg_murajaah' => round($avgMurajaah, 2),
            'total_ziyadah' => $sumZiyadah,
            'total_murajaah' => $sumMurajaah,
        ];
    }

    /**
     * Pilar C: Disiplin (30%)
     */
    private function calculateDisiplin(Santri $student, Carbon $startDate, Carbon $endDate): array
    {
        $violations = Violation::where('santri_id', $student->id)
            ->whereBetween('date', [$startDate->format('Y-m-d 00:00:00'), $endDate->format('Y-m-d 23:59:59')])
            ->with('type')
            ->get();

        $totalPoints = $violations->sum(function ($v) {
            return $v->type ? $v->type->sdi_penalty : 0;
        });

        $score = max(100 - $totalPoints, 0);

        return [
            'score' => (float) $score,
            'points_deducted' => $totalPoints,
            'violations_count' => $violations->count(),
        ];
    }

    /**
     * Pilar D: Pembinaan (10%)
     */
    private function calculatePembinaan(Santri $student): array
    {
        // Check active/monitoring cases
        $cases = KasusPembinaan::where('santri_id', $student->id)
            ->whereIn('status', ['Aktif', 'Monitoring'])
            ->get();

        if ($cases->where('status', 'Aktif')->isNotEmpty()) {
            $score = 85.0;
            $status = 'Aktif';
        } elseif ($cases->where('status', 'Monitoring')->isNotEmpty()) {
            $score = 95.0;
            $status = 'Monitoring';
        } else {
            $score = 100.0;
            $status = 'Nihil';
        }

        return [
            'score' => $score,
            'status' => $status,
            'active_cases_count' => $cases->where('status', 'Aktif')->count(),
            'monitoring_cases_count' => $cases->where('status', 'Monitoring')->count(),
        ];
    }

    /**
     * Determine Alert status based on EWS rules.
     */
    private function determineAlerts(Santri $student, float $sdi, Carbon $startDate, Carbon $endDate): array
    {
        // 1. Check Bolos/Terlambat counts in rolling 30 days
        $sessionIds = ActivitySession::whereBetween('date', [$startDate->format('Y-m-d 00:00:00'), $endDate->format('Y-m-d 23:59:59')])
            ->pluck('id');

        $attendances = Attendance::whereIn('activity_session_id', $sessionIds)
            ->where('santri_id', $student->id)
            ->get();

        $bolosCount = $attendances->where('status', 'Bolos')->count();
        $terlambatCount = $attendances->where('status', 'Terlambat')->count();

        // 2. Check for Heavy/Berat violations in past 30 days
        $hasHeavyViolation = Violation::where('santri_id', $student->id)
            ->whereBetween('date', [$startDate->format('Y-m-d 00:00:00'), $endDate->format('Y-m-d 23:59:59')])
            ->whereHas('type', function ($q) {
                $q->where('severity', 'Berat');
            })
            ->exists();

        // 3. Check for Active counseling cases
        $hasActiveCase = KasusPembinaan::where('santri_id', $student->id)
            ->where('status', 'Aktif')
            ->exists();

        // RED Alert conditions:
        // - SDI < 60
        // - Bolos > 5
        // - Heavy violation exists
        $red = ($sdi < 60) || ($bolosCount > 5) || $hasHeavyViolation;

        // YELLOW Alert conditions:
        // - SDI < 75
        // - Terlambat > 10
        // - Active counseling case exists
        $yellow = !$red && (($sdi < 75) || ($terlambatCount > 10) || $hasActiveCase);

        $status = 'Aman';
        if ($red) {
            $status = 'Merah';
        } elseif ($yellow) {
            $status = 'Kuning';
        }

        return [
            'red' => $red,
            'yellow' => $yellow,
            'status' => $status,
            'bolos_count' => $bolosCount,
            'terlambat_count' => $terlambatCount,
        ];
    }

    /**
     * Get active discipline points, if needs sanksi warning, and sanksi category.
     */
    public function getActiveDisciplinePointsData(Santri $student): array
    {
        $activePoints = (int) Violation::where('santri_id', $student->id)
            ->whereNull('sanksi_id')
            ->whereHas('type')
            ->with('type')
            ->get()
            ->sum(function ($v) {
                return $v->type->discipline_points;
            });

        $needsSanksi = $activePoints >= 5;
        $kategoriSanksi = null;
        if ($activePoints >= 15) {
            $kategoriSanksi = 'Pemanggilan Wali';
        } elseif ($activePoints >= 10) {
            $kategoriSanksi = 'Sedang';
        } elseif ($activePoints >= 5) {
            $kategoriSanksi = 'Ringan';
        }

        return [
            'points' => $activePoints,
            'needs_sanksi' => $needsSanksi,
            'kategori' => $kategoriSanksi,
        ];
    }
}
