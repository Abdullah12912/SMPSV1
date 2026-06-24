<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-slate-900 leading-tight">
            {{ __('Profil & Perkembangan Santri') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        <!-- Back Navigation -->
        <div class="flex items-center justify-between">
            <a href="{{ route('santri.index') }}" class="inline-flex items-center text-slate-500 hover:text-slate-900 text-sm font-semibold transition">
                <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Daftar
            </a>
            
            <a href="{{ route('santri.edit', $student->id) }}" class="inline-flex items-center justify-center px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition duration-150 shadow-sm">
                Edit Profil
            </a>
        </div>

        @if (session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-100 rounded-2xl flex items-center space-x-3 text-sm text-emerald-850 font-semibold shadow-sm shadow-emerald-50">
                <svg class="h-5 w-5 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Layout Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Left Column: Identitas & SDI Widgets -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Identitas Card -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col sm:flex-row gap-6">
                    <div class="h-16 w-16 bg-emerald-800 text-white rounded-2xl flex items-center justify-center text-2xl font-bold border border-emerald-950 shrink-0 self-center sm:self-start">
                        {{ substr($student->nama, 0, 2) }}
                    </div>
                    <div class="flex-1 space-y-4">
                        <div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200 mb-2">
                                Kelas: {{ $student->jenjang }} - {{ $student->kelas }}
                            </span>
                            <h3 class="text-xl font-bold text-slate-900">{{ $student->nama }}</h3>
                            <span class="text-sm text-slate-400 font-medium">NIS: {{ $student->nis }} • Panggilan: "{{ $student->nama_panggilan }}"</span>
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-2 text-sm border-t border-slate-100 pt-4">
                            <div>
                                <span class="text-slate-400 block text-xs">Lahir</span>
                                <span class="font-bold text-slate-700">{{ $student->tempat_lahir }}, {{ $student->tanggal_lahir?->format('d M Y') }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-xs">Orang Tua / Wali</span>
                                <span class="font-bold text-slate-700">{{ $student->nama_wali }} ({{ $student->nomor_wali }})</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SDI Dashboard Cards -->
                <div class="space-y-4">
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest">Student Development Index (SDI) Rolling 30 Hari</h4>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Overall Score Card -->
                        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex items-center justify-between col-span-1">
                            <div class="space-y-1">
                                <span class="text-sm font-semibold text-slate-500 block">Indeks Perkembangan (SDI)</span>
                                @php
                                    $status = $sdiData['alert_status'] ?? 'Aman';
                                    $badgeStyle = match($status) {
                                        'Merah' => 'bg-rose-100 text-rose-800 border-rose-200 animate-pulse',
                                        'Kuning' => 'bg-amber-100 text-amber-800 border-amber-200',
                                        default => 'bg-emerald-100 text-emerald-800 border-emerald-200'
                                    };
                                @endphp
                                <div class="flex items-center space-x-2 pt-1">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $badgeStyle }}">
                                        <span class="h-2 w-2 rounded-full mr-1.5 {{ match($status){ 'Merah' => 'bg-rose-600', 'Kuning' => 'bg-amber-500', default => 'bg-emerald-500' } }}"></span>
                                        EWS Status: {{ $status }}
                                    </span>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-4xl font-black text-slate-900 tracking-tight">{{ $sdiData['sdi'] }}</span>
                                <span class="text-xs text-slate-400 block font-bold">Skala 100</span>
                            </div>
                        </div>

                        <!-- Active Discipline Points Card -->
                        <div x-data="{ showSanksiForm: false }" class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col justify-between col-span-1 relative">
                            <div class="flex items-center justify-between">
                                <div class="space-y-1">
                                    <span class="text-sm font-semibold text-slate-500 block">Poin Disiplin Aktif</span>
                                    
                                    @php
                                        $actPoints = $sdiData['discipline_points_data']['points'] ?? 0;
                                        $needsSanksi = $sdiData['discipline_points_data']['needs_sanksi'] ?? false;
                                        $katSanksi = $sdiData['discipline_points_data']['kategori'] ?? '';
                                        
                                        $pointStyle = match(true) {
                                            $actPoints >= 5 => 'text-rose-600',
                                            $actPoints >= 3 => 'text-amber-600',
                                            default => 'text-emerald-600'
                                        };
                                    @endphp
                                    <div class="flex flex-col pt-1">
                                        <span class="text-2xl font-black {{ $pointStyle }} tracking-tight">
                                            {{ $actPoints }} <span class="text-xs text-slate-400 font-bold">/ 5 Threshold</span>
                                        </span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    @if($needsSanksi)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-200 animate-pulse">
                                            ⚠ Butuh Sanksi ({{ $katSanksi }})
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                            Disiplin Aman
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="mt-4 pt-3 border-t border-slate-50 flex items-center justify-between">
                                <span class="text-xs text-slate-400 font-semibold">Operasional Harian</span>
                                @if($actPoints > 0)
                                    <button @click="showSanksiForm = !showSanksiForm" class="inline-flex items-center justify-center px-3 py-1.5 bg-slate-900 hover:bg-slate-800 text-white text-[10px] font-bold rounded-lg transition duration-150">
                                        <span x-show="!showSanksiForm">Berikan Sanksi</span>
                                        <span x-show="showSanksiForm" x-cloak>Tutup Form</span>
                                    </button>
                                @endif
                            </div>

                            <!-- Sanksi Quick Form Modal/Inline -->
                            <div x-show="showSanksiForm" x-cloak class="absolute left-0 right-0 top-full mt-2 bg-white rounded-2xl shadow-xl border border-slate-100 p-5 z-20 space-y-4">
                                <h5 class="text-xs font-bold text-slate-900 border-b border-slate-100 pb-2">Catat Pemberian Sanksi</h5>
                                <form method="POST" action="{{ route('sanksi.store') }}" class="space-y-3 text-xs">
                                    @csrf
                                    <input type="hidden" name="santri_id" value="{{ $student->id }}">
                                    
                                    <div>
                                        <label class="block font-bold text-slate-700 mb-1">Kategori Sanksi *</label>
                                        <select name="kategori" required class="w-full py-1.5 px-2 border border-slate-200 rounded-lg text-xs focus:outline-none focus:border-emerald-500">
                                            <option value="Ringan" {{ $katSanksi === 'Ringan' ? 'selected' : '' }}>Sanksi Ringan (Teguran)</option>
                                            <option value="Sedang" {{ $katSanksi === 'Sedang' ? 'selected' : '' }}>Sanksi Sedang (Piket Ekstra)</option>
                                            <option value="Pemanggilan Wali" {{ $katSanksi === 'Pemanggilan Wali' ? 'selected' : '' }}>Pemanggilan Wali / Orang Tua</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block font-bold text-slate-700 mb-1">Tanggal Pemberian *</label>
                                        <input type="date" name="tanggal" value="{{ \Carbon\Carbon::today()->format('Y-m-d') }}" required class="w-full py-1 px-2 border border-slate-200 rounded-lg text-xs focus:outline-none">
                                    </div>

                                    <div>
                                        <label class="block font-bold text-slate-700 mb-1">Keterangan Hukuman *</label>
                                        <textarea name="keterangan" rows="2" placeholder="Sebutkan jenis hukuman yang dijalankan santri..." required class="w-full py-1 px-2 border border-slate-200 rounded-lg text-xs focus:outline-none"></textarea>
                                    </div>

                                    <div class="flex items-center justify-end space-x-2 pt-2 border-t border-slate-100">
                                        <button type="button" @click="showSanksiForm = false" class="px-2.5 py-1.5 border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold rounded-lg">Batal</button>
                                        <button type="submit" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-lg shadow-sm">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Pilar 1: Ibadah -->
                        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex flex-col justify-between">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">1. Ibadah (35%)</span>
                                    <span class="text-xs text-slate-500">Log absensi sesi wajib</span>
                                </div>
                                <span class="text-xl font-extrabold text-emerald-800 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-100">{{ $sdiData['ibadah']['score'] }}</span>
                            </div>
                            <div class="grid grid-cols-5 gap-2 text-center text-xs">
                                <div class="bg-slate-50 rounded-lg p-1.5 border border-slate-100">
                                    <span class="block font-bold text-emerald-600">{{ $sdiData['ibadah']['hadir'] }}</span>
                                    <span class="text-[9px] text-slate-400 uppercase">Hadir</span>
                                </div>
                                <div class="bg-slate-50 rounded-lg p-1.5 border border-slate-100">
                                    <span class="block font-bold text-amber-600">{{ $sdiData['ibadah']['terlambat'] }}</span>
                                    <span class="text-[9px] text-slate-400 uppercase">Late</span>
                                </div>
                                <div class="bg-slate-50 rounded-lg p-1.5 border border-slate-100">
                                    <span class="block font-bold text-rose-600">{{ $sdiData['ibadah']['bolos'] }}</span>
                                    <span class="text-[9px] text-slate-400 uppercase">Bolos</span>
                                </div>
                                <div class="bg-slate-50 rounded-lg p-1.5 border border-slate-100">
                                    <span class="block font-bold text-blue-600">{{ $sdiData['ibadah']['izin'] }}</span>
                                    <span class="text-[9px] text-slate-400 uppercase">Izin</span>
                                </div>
                                <div class="bg-slate-50 rounded-lg p-1.5 border border-slate-100">
                                    <span class="block font-bold text-indigo-600">{{ $sdiData['ibadah']['sakit'] }}</span>
                                    <span class="text-[9px] text-slate-400 uppercase">Sakit</span>
                                </div>
                            </div>
                        </div>

                        <!-- Pilar 2: Tahfidz -->
                        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex flex-col justify-between">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">2. Tahfidz (25%)</span>
                                    <span class="text-xs text-slate-500">Capaian hal vs target rolling</span>
                                </div>
                                <span class="text-xl font-extrabold text-teal-800 bg-teal-50 px-2.5 py-1 rounded-lg border border-teal-100">{{ $sdiData['tahfidz']['score'] }}</span>
                            </div>
                            <div class="space-y-2 text-xs">
                                <div class="flex justify-between border-b border-slate-100 pb-1.5">
                                    <span class="text-slate-500">Rata-rata Ziyadah / Hari</span>
                                    <span class="font-bold text-slate-800">{{ $sdiData['tahfidz']['avg_ziyadah'] }} / {{ $student->target_ziyadah_harian }} hal</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-500">Rata-rata Murajaah / Hari</span>
                                    <span class="font-bold text-slate-800">{{ $sdiData['tahfidz']['avg_murajaah'] }} / {{ $student->target_murajaah_harian }} hal</span>
                                </div>
                            </div>
                        </div>

                        <!-- Pilar 3: Disiplin -->
                        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex flex-col justify-between">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">3. Disiplin (30%)</span>
                                    <span class="text-xs text-slate-500">Pengurangan poin pelanggaran</span>
                                </div>
                                <span class="text-xl font-extrabold text-amber-800 bg-amber-50 px-2.5 py-1 rounded-lg border border-amber-100">{{ $sdiData['disiplin']['score'] }}</span>
                            </div>
                            <div class="space-y-2 text-xs">
                                <div class="flex justify-between border-b border-slate-100 pb-1.5">
                                    <span class="text-slate-500">Jumlah Pelanggaran</span>
                                    <span class="font-bold text-slate-800">{{ $sdiData['disiplin']['violations_count'] }} Kejadian</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-500">Total Potongan Poin</span>
                                    <span class="font-bold text-rose-600">-{{ $sdiData['disiplin']['points_deducted'] }} Poin</span>
                                </div>
                            </div>
                        </div>

                        <!-- Pilar 4: Pembinaan -->
                        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex flex-col justify-between">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">4. Pembinaan (10%)</span>
                                    <span class="text-xs text-slate-500">Status kasus bimbingan santri</span>
                                </div>
                                <span class="text-xl font-extrabold text-violet-800 bg-violet-50 px-2.5 py-1 rounded-lg border border-violet-100">{{ $sdiData['pembinaan']['score'] }}</span>
                            </div>
                            <div class="space-y-2 text-xs">
                                <div class="flex justify-between border-b border-slate-100 pb-1.5">
                                    <span class="text-slate-500">Status Bimbingan</span>
                                    <span class="font-bold text-slate-800">{{ $sdiData['pembinaan']['status'] }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-500">Kasus Aktif / Monitoring</span>
                                    <span class="font-bold text-slate-800">{{ $sdiData['pembinaan']['active_cases_count'] }} / {{ $sdiData['pembinaan']['monitoring_cases_count'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Timeline Perkembangan -->
            <div class="space-y-4">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest">Timeline Riwayat Santri</h4>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 max-h-[70vh] overflow-y-auto">
                    @if (count($timeline) > 0)
                        <!-- Timeline Vertical Wrapper -->
                        <div class="flow-root">
                            <ul class="-mb-8">
                                @foreach ($timeline as $index => $item)
                                    <li>
                                        <div class="relative pb-8">
                                            <!-- Line -->
                                            @if ($index !== count($timeline) - 1)
                                                <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-slate-100" aria-hidden="true"></span>
                                            @endif
                                            
                                            <div class="relative flex space-x-3">
                                                <!-- Icon Badge -->
                                                <div>
                                                    <span class="h-8 w-8 rounded-xl bg-{{ $item['color'] }}-100 text-{{ $item['color'] }}-700 flex items-center justify-center ring-4 ring-white border border-{{ $item['color'] }}-200">
                                                        <!-- Icon Switch -->
                                                        @if ($item['icon'] === 'calendar')
                                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                        @elseif ($item['icon'] === 'book-open')
                                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                                        @elseif ($item['icon'] === 'exclamation-circle')
                                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                                        @elseif ($item['icon'] === 'plane-departure')
                                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                        @elseif ($item['icon'] === 'user-shield')
                                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                                        @else
                                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                                                        @endif
                                                    </span>
                                                </div>
                                                
                                                <!-- Content -->
                                                <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                                    <div>
                                                        <p class="text-sm font-bold text-slate-800">{{ $item['title'] }}</p>
                                                        <p class="text-xs text-slate-600 mt-1">{!! $item['description'] !!}</p>
                                                    </div>
                                                    <div class="text-right text-xs whitespace-nowrap text-slate-400">
                                                        <time datetime="{{ $item['date'] }}">{{ \Carbon\Carbon::parse($item['date'])->format('d M Y') }}</time>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @else
                        <div class="text-center py-12 text-slate-400">
                            <svg class="h-10 w-10 mx-auto mb-2 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Belum ada riwayat aktivitas.
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
