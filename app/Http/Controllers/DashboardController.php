<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\Attendance;
use App\Models\Violation;
use App\Models\KasusPembinaan;
use App\Models\ActivitySession;
use App\Services\SdiService;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    protected $sdiService;

    public function __construct(SdiService $sdiService)
    {
        $this->sdiService = $sdiService;
    }

    /**
     * Renders dashboard tailored to user roles.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        
        // Check roles and delegate
        if ($user->hasRole('Super Admin')) {
            return $this->superAdminDashboard();
        } elseif ($user->hasRole('Kepala Sekolah')) {
            return $this->kepsekDashboard();
        } elseif ($user->hasRole('Mudir')) {
            return $this->mudirDashboard();
        } else {
            // Default role is Musyrif
            return $this->musyrifDashboard();
        }
    }

    /**
     * Dashboard: Super Admin
     */
    private function superAdminDashboard()
    {
        $totalUsers = \App\Models\User::count();
        $totalSantri = Santri::count();
        $activeSantri = Santri::where('is_active', true)->count();
        
        // Eager load some audit logs for activity summary
        $logs = \Spatie\Activitylog\Models\Activity::latest()->take(10)->get();

        return view('dashboard.superadmin', compact('totalUsers', 'totalSantri', 'activeSantri', 'logs'));
    }

    /**
     * Dashboard: Musyrif (Mobile First focus)
     */
    private function musyrifDashboard()
    {
        $totalSantri = Santri::where('is_active', true)->count();
        $activeCases = KasusPembinaan::where('status', 'Aktif')->count();

        // Today's attendance summary
        $todayStr = Carbon::today()->format('Y-m-d');
        $sessionIds = ActivitySession::where('date', $todayStr)->pluck('id');
        
        $todayAttendance = Attendance::whereIn('activity_session_id', $sessionIds)->get();
        $hadir = $todayAttendance->where('status', 'Hadir')->count();
        $terlambat = $todayAttendance->where('status', 'Terlambat')->count();
        $bolos = $todayAttendance->where('status', 'Bolos')->count();
        $izin = $todayAttendance->where('status', 'Izin')->count();
        $sakit = $todayAttendance->where('status', 'Sakit')->count();

        $attendanceSummary = [
            'hadir' => $hadir,
            'terlambat' => $terlambat,
            'bolos' => $bolos,
            'izin' => $izin,
            'sakit' => $sakit,
            'total' => $todayAttendance->count()
        ];

        // Latest violations
        $latestViolations = Violation::with(['student', 'type'])->latest()->take(5)->get();

        // Active Alerts (filter active students with Red/Yellow alerts)
        $students = Santri::where('is_active', true)
            ->with(['attendances.session.template', 'violations.type', 'kasusPembinaans', 'halaqahs'])
            ->get();

        $redAlerts = 0;
        $yellowAlerts = 0;
        $alertStudents = [];
        $sanksiQueue = [];

        foreach ($students as $student) {
            $calc = $this->sdiService->calculate($student);
            if ($calc['alert_status'] === 'Merah') {
                $redAlerts++;
                if (count($alertStudents) < 5) {
                    $alertStudents[] = [
                        'student' => $student,
                        'sdi' => $calc['sdi'],
                        'status' => 'Merah'
                    ];
                }
            } elseif ($calc['alert_status'] === 'Kuning') {
                $yellowAlerts++;
                if (count($alertStudents) < 5 && count($alertStudents) + $redAlerts < 5) {
                    $alertStudents[] = [
                        'student' => $student,
                        'sdi' => $calc['sdi'],
                        'status' => 'Kuning'
                    ];
                }
            }

            // Check if student has outstanding sanksi needs
            $pointsData = $calc['discipline_points_data'] ?? ['points' => 0, 'needs_sanksi' => false, 'kategori' => null];
            if ($pointsData['needs_sanksi']) {
                $sanksiQueue[] = [
                    'student' => $student,
                    'points' => $pointsData['points'],
                    'kategori' => $pointsData['kategori']
                ];
            }
        }

        // Sort sanksi queue by points descending
        usort($sanksiQueue, function ($a, $b) {
            return $b['points'] <=> $a['points'];
        });

        return view('dashboard.musyrif', compact(
            'totalSantri',
            'activeCases',
            'attendanceSummary',
            'latestViolations',
            'redAlerts',
            'yellowAlerts',
            'alertStudents',
            'sanksiQueue'
        ));
    }

    /**
     * Dashboard: Kepala Sekolah (Academic/Progress focus)
     */
    private function kepsekDashboard()
    {
        $students = Santri::where('is_active', true)
            ->with(['attendances.session.template', 'violations.type', 'kasusPembinaans', 'halaqahs'])
            ->get();

        $totalSdi = 0;
        $count = $students->count();
        
        $ibadahSum = 0;
        $tahfidzSum = 0;
        $disiplinSum = 0;
        $pembinaanSum = 0;

        foreach ($students as $student) {
            $calc = $this->sdiService->calculate($student);
            $totalSdi += $calc['sdi'];
            $ibadahSum += $calc['ibadah']['score'];
            $tahfidzSum += $calc['tahfidz']['score'];
            $disiplinSum += $calc['disiplin']['score'];
            $pembinaanSum += $calc['pembinaan']['score'];
        }

        $avgSdi = $count > 0 ? round($totalSdi / $count, 1) : 0;
        $avgIbadah = $count > 0 ? round($ibadahSum / $count, 1) : 0;
        $avgTahfidz = $count > 0 ? round($tahfidzSum / $count, 1) : 0;
        $avgDisiplin = $count > 0 ? round($disiplinSum / $count, 1) : 0;
        $avgPembinaan = $count > 0 ? round($pembinaanSum / $count, 1) : 0;

        // Statistics counts
        $totalViolations = Violation::whereBetween('date', [Carbon::today()->subDays(29)->format('Y-m-d'), Carbon::today()->format('Y-m-d')])->count();
        
        // Sum total tahfidz disetor in rolling 30 days
        $totalZiyadah = \App\Models\Halaqah::whereBetween('tanggal', [Carbon::today()->subDays(29)->format('Y-m-d'), Carbon::today()->format('Y-m-d')])->sum('ziyadah_pages');
        $totalMurajaah = \App\Models\Halaqah::whereBetween('tanggal', [Carbon::today()->subDays(29)->format('Y-m-d'), Carbon::today()->format('Y-m-d')])->sum('murajaah_pages');

        return view('dashboard.kepsek', compact(
            'avgSdi',
            'avgIbadah',
            'avgTahfidz',
            'avgDisiplin',
            'avgPembinaan',
            'totalViolations',
            'totalZiyadah',
            'totalMurajaah',
            'count'
        ));
    }

    /**
     * Dashboard: Mudir (Strategic & Warning System focus)
     */
    private function mudirDashboard()
    {
        $students = Santri::where('is_active', true)
            ->with(['attendances.session.template', 'violations.type', 'kasusPembinaans', 'halaqahs'])
            ->get();

        $totalSdi = 0;
        $count = $students->count();
        $redAlerts = 0;
        $yellowAlerts = 0;

        $priorityList = [];

        foreach ($students as $student) {
            $calc = $this->sdiService->calculate($student);
            $totalSdi += $calc['sdi'];

            if ($calc['alert_status'] === 'Merah') {
                $redAlerts++;
                $priorityList[] = [
                    'student' => $student,
                    'sdi' => $calc['sdi'],
                    'status' => 'Merah',
                    'reason' => $this->getAlertReason($calc)
                ];
            } elseif ($calc['alert_status'] === 'Kuning') {
                $yellowAlerts++;
                $priorityList[] = [
                    'student' => $student,
                    'sdi' => $calc['sdi'],
                    'status' => 'Kuning',
                    'reason' => $this->getAlertReason($calc)
                ];
            }
        }

        $avgSdi = $count > 0 ? round($totalSdi / $count, 1) : 0;

        // Sort priority list by SDI ascending (lowest SDI first)
        usort($priorityList, function ($a, $b) {
            return $a['sdi'] <=> $b['sdi'];
        });

        // Limit priority list to 10 students
        $priorityList = array_slice($priorityList, 0, 10);

        return view('dashboard.mudir', compact('avgSdi', 'count', 'redAlerts', 'yellowAlerts', 'priorityList'));
    }

    /**
     * Helper to state the primary reason for a student's warning flag.
     */
    private function getAlertReason(array $calc): string
    {
        if ($calc['alert_status'] === 'Merah') {
            if ($calc['sdi'] < 60) return "Indeks SDI sangat rendah ({$calc['sdi']})";
            if ($calc['alert_merah'] && isset($calc['bolos_count']) && $calc['bolos_count'] > 5) return "Bolos > 5 kali ({$calc['bolos_count']}x)";
            return "Terjadi pelanggaran berat";
        } else {
            if ($calc['sdi'] < 75) return "Indeks SDI rendah ({$calc['sdi']})";
            if (isset($calc['terlambat_count']) && $calc['terlambat_count'] > 10) return "Sering terlambat ({$calc['terlambat_count']}x)";
            return "Kasus pembinaan aktif";
        }
    }
}
