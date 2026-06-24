<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Services\SdiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class SantriController extends Controller
{
    protected $sdiService;

    public function __construct(SdiService $sdiService)
    {
        $this->sdiService = $sdiService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Santri::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nama_panggilan', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        // Filters
        if ($request->filled('jenjang')) {
            $query->where('jenjang', $request->input('jenjang'));
        }

        if ($request->filled('kelas')) {
            $query->where('kelas', $request->input('kelas'));
        }

        if ($request->input('status', 'aktif') === 'aktif') {
            $query->where('is_active', true);
        } elseif ($request->input('status') === 'nonaktif') {
            $query->where('is_active', false);
        }

        // Eager load for rolling 30 days SDI calculation
        $students = $query->with([
            'attendances.session.template',
            'violations.type',
            'kasusPembinaans',
            'halaqahs'
        ])->orderBy('nama')->paginate(15)->withQueryString();

        // Calculate SDI for each student for list view
        foreach ($students as $student) {
            $student->sdi_data = $this->sdiService->calculate($student);
        }

        // Get unique classes for filter dropdown
        $classes = Santri::distinct()->pluck('kelas')->filter()->values();

        return view('santri.index', compact('students', 'classes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('santri.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|string|unique:santris,nis',
            'nama' => 'required|string|max:255',
            'nama_panggilan' => 'required|string|max:100',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'jenjang' => 'required|in:SMP,SMA',
            'kelas' => 'required|string|max:50',
            'nama_wali' => 'required|string|max:255',
            'nomor_wali' => 'required|string|max:20',
            'target_ziyadah_harian' => 'required|numeric|min:0',
            'target_murajaah_harian' => 'required|numeric|min:0',
        ]);

        Santri::create($request->all());

        return redirect()->route('santri.index')->with('success', 'Data santri berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Santri $santri)
    {
        $student = $santri;
        // Eager load all relations for detailed view
        $student->load([
            'attendances.session.template',
            'violations.type',
            'halaqahs.musyrif',
            'perizinans.approver',
            'kasusPembinaans.logs',
            'sanksis.musyrif'
        ]);

        // Calculate current SDI
        $sdiData = $this->sdiService->calculate($student);

        // Generate Consolidated Timeline
        $timeline = [];

        // 1. Add Attendances
        foreach ($student->attendances as $att) {
            $session = $att->session;
            if ($session) {
                $statusColor = match($att->status) {
                    'Hadir' => 'emerald',
                    'Terlambat' => 'amber',
                    'Izin' => 'blue',
                    'Sakit' => 'indigo',
                    'Bolos' => 'rose',
                    default => 'gray'
                };
                $timeline[] = [
                    'date' => $session->date,
                    'type' => 'Absensi',
                    'title' => "Kehadiran: " . ($session->template ? $session->template->name : 'Kegiatan'),
                    'description' => "Status: <strong>{$att->status}</strong>" . ($session->notes ? " ({$session->notes})" : ""),
                    'color' => $statusColor,
                    'icon' => 'calendar',
                ];
            }
        }

        // 2. Add Halaqahs
        foreach ($student->halaqahs as $hal) {
            $timeline[] = [
                'date' => $hal->tanggal,
                'type' => 'Tahfidz',
                'title' => "Setoran Halaqah {$hal->jenis}",
                'description' => "Ziyadah: <strong>{$hal->ziyadah_pages} hal</strong>, Murajaah: <strong>{$hal->murajaah_pages} hal</strong>" . ($hal->catatan ? "<br><span class='italic text-gray-500'>Note: {$hal->catatan}</span>" : ""),
                'color' => 'teal',
                'icon' => 'book-open',
            ];
        }

        // 3. Add Violations
        foreach ($student->violations as $vio) {
            $severityColor = match($vio->type->severity ?? '') {
                'Berat' => 'rose',
                'Sedang' => 'orange',
                default => 'amber'
            };
            $timeline[] = [
                'date' => $vio->date,
                'type' => 'Pelanggaran',
                'title' => "Pelanggaran: " . ($vio->type ? $vio->type->name : 'Lainnya'),
                'description' => "Kategori: <strong>" . ($vio->type ? $vio->type->severity : 'Sedang') . "</strong> (-" . ($vio->type ? $vio->type->sdi_penalty : 0) . " SDI Penalti, " . ($vio->type ? $vio->type->discipline_points : 0) . " Poin Disiplin)" . ($vio->notes ? "<br><span class='text-gray-500'>Ket: {$vio->notes}</span>" : ""),
                'color' => $severityColor,
                'icon' => 'exclamation-circle',
            ];
        }

        // 4. Add Leaves / Perizinan
        foreach ($student->perizinans as $per) {
            $statusColor = match($per->status) {
                'Disetujui' => 'emerald',
                'Ditolak' => 'rose',
                default => 'amber'
            };
            $timeline[] = [
                'date' => $per->tanggal_mulai,
                'type' => 'Perizinan',
                'title' => "Perizinan: {$per->jenis}",
                'description' => "Status: <strong>{$per->status}</strong> ({$per->tanggal_mulai->format('d M')} s/d {$per->tanggal_selesai->format('d M')})<br><span class='text-gray-500'>Alasan: {$per->alasan}</span>",
                'color' => $statusColor,
                'icon' => 'plane-departure',
            ];
        }

        // 4b. Add Sanksis
        foreach ($student->sanksis as $sanksi) {
            $timeline[] = [
                'date' => $sanksi->tanggal,
                'type' => 'Sanksi',
                'title' => "Sanksi Dijatuhkan: {$sanksi->kategori}",
                'description' => "Detail: {$sanksi->keterangan}<br><span class='text-gray-500'>Oleh: " . ($sanksi->musyrif->name ?? 'Musyrif') . "</span>",
                'color' => 'rose',
                'icon' => 'user-shield',
            ];
        }

        // 5. Add Counseling Cases
        foreach ($student->kasusPembinaans as $case) {
            $caseColor = match($case->status) {
                'Ditutup' => 'emerald',
                'Monitoring' => 'amber',
                default => 'rose'
            };
            $timeline[] = [
                'date' => $case->created_at,
                'type' => 'Pembinaan',
                'title' => "Kasus Pembinaan Dibuka: {$case->judul_kasus}",
                'description' => "Masalah: {$case->permasalahan}<br>Status: <strong>{$case->status}</strong>",
                'color' => $caseColor,
                'icon' => 'user-shield',
            ];

            // 6. Add Counseling Action Logs
            foreach ($case->logs as $log) {
                $timeline[] = [
                    'date' => $log->tanggal,
                    'type' => 'Pembinaan Log',
                    'title' => "Tindakan Kasus: {$case->judul_kasus}",
                    'description' => "Tindakan: <strong>{$log->tindakan}</strong><br>Hasil: {$log->hasil}",
                    'color' => 'violet',
                    'icon' => 'clipboard-list',
                ];
            }
        }

        // Sort timeline by date descending
        usort($timeline, function ($a, $b) {
            return Carbon::parse($b['date'])->timestamp <=> Carbon::parse($a['date'])->timestamp;
        });

        return view('santri.show', compact('student', 'sdiData', 'timeline'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Santri $santri)
    {
        $student = $santri;
        return view('santri.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Santri $santri)
    {
        $student = $santri;
        $request->validate([
            'nis' => 'required|string|unique:santris,nis,' . $student->id,
            'nama' => 'required|string|max:255',
            'nama_panggilan' => 'required|string|max:100',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'jenjang' => 'required|in:SMP,SMA',
            'kelas' => 'required|string|max:50',
            'nama_wali' => 'required|string|max:255',
            'nomor_wali' => 'required|string|max:20',
            'target_ziyadah_harian' => 'required|numeric|min:0',
            'target_murajaah_harian' => 'required|numeric|min:0',
            'is_active' => 'required|boolean',
        ]);

        $data = $request->all();

        // Handle is_active changes for left_at timestamp
        if ($request->input('is_active') == 0 && $student->is_active) {
            $data['left_at'] = now();
        } elseif ($request->input('is_active') == 1) {
            $data['left_at'] = null;
        }

        $student->update($data);

        return redirect()->route('santri.index')->with('success', 'Data santri berhasil diperbarui.');
    }

    /**
     * Import students from a uploaded CSV file.
     */
    public function importCsv(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $file = $request->file('csv_file');
        $filePath = $file->getRealPath();

        // Parse CSV
        $fileHandle = fopen($filePath, 'r');
        $header = fgetcsv($fileHandle, 1000, ',');

        if (!$header) {
            fclose($fileHandle);
            return redirect()->back()->withErrors(['csv_file' => 'File CSV kosong atau tidak valid.']);
        }

        // Clean headers
        $header = array_map(function ($h) {
            return strtolower(trim($h));
        }, $header);

        // Required headers mapping
        $requiredHeaders = [
            'nis' => 'nis',
            'nama' => 'nama',
            'nama_panggilan' => 'nama_panggilan',
            'tempat_lahir' => 'tempat_lahir',
            'tanggal_lahir' => 'tanggal_lahir',
            'jenjang' => 'jenjang',
            'kelas' => 'kelas',
            'nama_wali' => 'nama_wali',
            'nomor_wali' => 'nomor_wali',
        ];

        // Ensure headers are present
        foreach ($requiredHeaders as $key => $val) {
            if (!in_array($key, $header)) {
                fclose($fileHandle);
                return redirect()->back()->withErrors(['csv_file' => "Header kolom '{$key}' wajib ada di CSV."]);
            }
        }

        $rowCount = 0;
        $importedCount = 0;
        $errors = [];

        while (($row = fgetcsv($fileHandle, 1000, ',')) !== false) {
            $rowCount++;
            $data = array_combine($header, $row);

            // Clean inputs
            $data = array_map('trim', $data);

            // Row Validator
            $validator = Validator::make($data, [
                'nis' => 'required|string|unique:santris,nis',
                'nama' => 'required|string|max:255',
                'nama_panggilan' => 'required|string|max:100',
                'tempat_lahir' => 'required|string|max:100',
                'tanggal_lahir' => 'required|date',
                'jenjang' => 'required|in:SMP,SMA,smp,sma',
                'kelas' => 'required|string|max:50',
                'nama_wali' => 'required|string|max:255',
                'nomor_wali' => 'required|string|max:20',
                'target_ziyadah_harian' => 'nullable|numeric|min:0',
                'target_murajaah_harian' => 'nullable|numeric|min:0',
            ]);

            if ($validator->fails()) {
                $errors[] = "Baris #{$rowCount}: " . implode(', ', $validator->errors()->all());
                continue;
            }

            // Create santri
            Santri::create([
                'nis' => $data['nis'],
                'nama' => $data['nama'],
                'nama_panggilan' => $data['nama_panggilan'],
                'tempat_lahir' => $data['tempat_lahir'],
                'tanggal_lahir' => $data['tanggal_lahir'],
                'jenjang' => strtoupper($data['jenjang']),
                'kelas' => $data['kelas'],
                'nama_wali' => $data['nama_wali'],
                'nomor_wali' => $data['nomor_wali'],
                'target_ziyadah_harian' => $data['target_ziyadah_harian'] ?? 1.00,
                'target_murajaah_harian' => $data['target_murajaah_harian'] ?? 2.00,
                'is_active' => true,
            ]);

            $importedCount++;
        }

        fclose($fileHandle);

        if (count($errors) > 0) {
            return redirect()->route('santri.index')->with('success', "Import selesai: {$importedCount} santri berhasil diimport.")
                ->withErrors($errors);
        }

        return redirect()->route('santri.index')->with('success', "Seluruh {$importedCount} santri berhasil diimport dari CSV.");
    }
}
