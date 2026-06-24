<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-slate-900 leading-tight">
            {{ __('Beranda Musyrif') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        <!-- Greeting Section -->
        <div class="bg-gradient-to-r from-emerald-800 to-emerald-950 p-6 rounded-2xl text-white shadow-md">
            <h3 class="text-lg font-bold">Ahlan wa Sahlan, {{ Auth::user()->name }}!</h3>
            <p class="text-xs text-emerald-200 mt-1">Hari ini: {{ Carbon\Carbon::now()->format('l, d M Y') }}. Selamat bertugas membimbing para santri.</p>
        </div>

        <!-- Quick Action Menu Grid -->
        <div class="grid grid-cols-2 gap-4">
            <a href="{{ route('session.index') }}" class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex flex-col items-center justify-center text-center hover:shadow-md transition">
                <span class="h-12 w-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center mb-3">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                </span>
                <span class="text-sm font-bold text-slate-800">Absensi Harian</span>
            </a>

            <a href="{{ route('halaqah.index') }}" class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex flex-col items-center justify-center text-center hover:shadow-md transition">
                <span class="h-12 w-12 rounded-2xl bg-teal-50 text-teal-700 flex items-center justify-center mb-3">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </span>
                <span class="text-sm font-bold text-slate-800">Halaqah Quran</span>
            </a>

            <a href="{{ route('violation.index') }}" class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex flex-col items-center justify-center text-center hover:shadow-md transition">
                <span class="h-12 w-12 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center mb-3">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </span>
                <span class="text-sm font-bold text-slate-800">Pelanggaran</span>
            </a>

            <a href="{{ route('pembinaan.index') }}" class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex flex-col items-center justify-center text-center hover:shadow-md transition">
                <span class="h-12 w-12 rounded-2xl bg-violet-50 text-violet-700 flex items-center justify-center mb-3">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </span>
                <span class="text-sm font-bold text-slate-800">Pembinaan</span>
            </a>
        </div>

        <!-- Summary Statistics Row -->
        <div class="grid grid-cols-3 gap-4">
            <div class="bg-white p-4 rounded-xl border border-slate-100 text-center">
                <span class="text-slate-400 text-[10px] uppercase font-bold block">Santri</span>
                <span class="text-xl font-black text-slate-800">{{ $totalSantri }}</span>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-100 text-center">
                <span class="text-slate-400 text-[10px] uppercase font-bold block">Kasus Aktif</span>
                <span class="text-xl font-black text-slate-800">{{ $activeCases }}</span>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-100 text-center">
                <span class="text-slate-400 text-[10px] uppercase font-bold block">Alert EWS</span>
                <span class="text-xl font-black text-rose-600">{{ $redAlerts + $yellowAlerts }}</span>
            </div>
        </div>

        <!-- Today's Attendance Summary -->
        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm space-y-4">
            <h4 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2">Kondisi Absensi Hari Ini</h4>
            
            <div class="grid grid-cols-5 gap-2 text-center text-xs">
                <div class="bg-emerald-50 text-emerald-800 rounded-xl p-2.5 border border-emerald-100">
                    <span class="text-lg font-black block">{{ $attendanceSummary['hadir'] }}</span>
                    <span class="text-[9px] font-bold uppercase block text-emerald-600">Hadir</span>
                </div>
                <div class="bg-amber-50 text-amber-800 rounded-xl p-2.5 border border-amber-100">
                    <span class="text-lg font-black block">{{ $attendanceSummary['terlambat'] }}</span>
                    <span class="text-[9px] font-bold uppercase block text-amber-600">Late</span>
                </div>
                <div class="bg-rose-50 text-rose-800 rounded-xl p-2.5 border border-rose-100">
                    <span class="text-lg font-black block">{{ $attendanceSummary['bolos'] }}</span>
                    <span class="text-[9px] font-bold uppercase block text-rose-600">Bolos</span>
                </div>
                <div class="bg-blue-50 text-blue-800 rounded-xl p-2.5 border border-blue-100">
                    <span class="text-lg font-black block">{{ $attendanceSummary['izin'] }}</span>
                    <span class="text-[9px] font-bold uppercase block text-blue-600">Izin</span>
                </div>
                <div class="bg-indigo-50 text-indigo-800 rounded-xl p-2.5 border border-indigo-100">
                    <span class="text-lg font-black block">{{ $attendanceSummary['sakit'] }}</span>
                    <span class="text-[9px] font-bold uppercase block text-indigo-600">Sakit</span>
                </div>
            </div>
        </div>

        <!-- Alert Warnings and Violations Split Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <div class="space-y-6">
                <!-- EWS Alerts List -->
                <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm space-y-4">
                    <div class="flex justify-between items-center border-b border-slate-100 pb-2">
                        <h4 class="text-sm font-bold text-slate-900">EWS Alerts Perkembangan</h4>
                        <span class="text-[10px] font-bold text-slate-400 uppercase">Perlu Tindakan</span>
                    </div>

                    <div class="divide-y divide-slate-100">
                        @forelse ($alertStudents as $alert)
                            <div class="py-3 flex items-center justify-between">
                                <div class="flex items-center space-x-2.5">
                                    <span class="h-2 w-2 rounded-full {{ $alert['status'] === 'Merah' ? 'bg-rose-600' : 'bg-amber-500' }}"></span>
                                    <a href="{{ route('santri.show', $alert['student']->id) }}" class="text-sm font-bold text-slate-900 hover:text-emerald-800 transition">
                                        {{ $alert['student']->nama_panggilan }}
                                    </a>
                                    <span class="text-[10px] text-slate-400 font-semibold uppercase">Kelas {{ $alert['student']->kelas }}</span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <span class="text-xs font-black text-slate-700 bg-slate-100 px-2 py-0.5 rounded border border-slate-200">SDI: {{ $alert['sdi'] }}</span>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded {{ $alert['status'] === 'Merah' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $alert['status'] }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="py-6 text-center text-xs text-slate-400">
                                Nihil. Semua perkembangan santri aman.
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Antrean Sanksi Disiplin List -->
                <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm space-y-4">
                    <div class="flex justify-between items-center border-b border-slate-100 pb-2">
                        <h4 class="text-sm font-bold text-slate-900">Antrean Sanksi Disiplin (>= 5 Poin)</h4>
                        <span class="text-[10px] font-bold text-slate-400 uppercase">Operasional</span>
                    </div>

                    <div class="divide-y divide-slate-100 text-xs">
                        @forelse ($sanksiQueue as $item)
                            <div class="py-3 flex items-center justify-between">
                                <div class="space-y-0.5">
                                    <a href="{{ route('santri.show', $item['student']->id) }}" class="font-bold text-slate-900 hover:text-emerald-800 transition">
                                        {{ $item['student']->nama }}
                                    </a>
                                    <div class="flex items-center space-x-1.5 pt-0.5">
                                        <span class="text-[10px] text-slate-400 font-semibold uppercase">Kelas {{ $item['student']->kelas }}</span>
                                        <span class="text-[10px] font-black text-rose-600">({{ $item['points'] }} Poin Aktif)</span>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2">
                                    @php
                                        $sStyle = match($item['kategori']) {
                                            'Pemanggilan Wali' => 'bg-rose-50 text-rose-700 border-rose-100',
                                            'Sedang' => 'bg-amber-50 text-amber-700 border-amber-100',
                                            default => 'bg-blue-50 text-blue-700 border-blue-100'
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold border {{ $sStyle }}">
                                        {{ $item['kategori'] }}
                                    </span>
                                    <a href="{{ route('santri.show', $item['student']->id) }}" class="inline-flex items-center justify-center px-2.5 py-1 bg-slate-900 hover:bg-slate-800 text-white rounded text-[10px] font-bold transition">
                                        Sanksi
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="py-6 text-center text-slate-400">
                                Nihil. Tidak ada antrean sanksi disiplin aktif.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Recent Violations List -->
            <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm space-y-4">
                <div class="flex justify-between items-center border-b border-slate-100 pb-2">
                    <h4 class="text-sm font-bold text-slate-900">Pelanggaran Terbaru</h4>
                    <a href="{{ route('violation.index') }}" class="text-xs text-emerald-700 font-bold hover:underline">Semua</a>
                </div>

                <div class="divide-y divide-slate-100 text-xs">
                    @forelse ($latestViolations as $vio)
                        <div class="py-3 flex justify-between items-start">
                            <div>
                                <a href="{{ route('santri.show', $vio->santri_id) }}" class="font-bold text-slate-900 hover:text-emerald-700 block transition">
                                    {{ $vio->student->nama_panggilan }}
                                </a>
                                <span class="text-slate-500">{{ $vio->type->name ?? 'Pelanggaran' }}</span>
                            </div>
                            <div class="text-right">
                                <span class="font-black text-rose-600 block">-{{ $vio->type->discipline_points ?? 0 }} Poin</span>
                                <span class="text-[10px] text-slate-400">{{ $vio->date->format('d M') }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="py-6 text-center text-slate-400">
                            Belum ada laporan pelanggaran tercatat.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

    </div>
</x-app-layout>
