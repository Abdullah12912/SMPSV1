<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-slate-900 leading-tight">
            {{ __('Dashboard Kepala Sekolah') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        <!-- Top Banner: Overall School-wide SDI -->
        <div class="bg-gradient-to-r from-emerald-800 to-emerald-950 p-6 rounded-2xl text-white shadow-md flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="text-xs uppercase font-extrabold tracking-widest text-emerald-300">Statistik Utama</span>
                <h3 class="text-xl font-bold mt-1">Rata-rata Indeks Perkembangan Santri (SDI) Sekolah</h3>
                <p class="text-xs text-emerald-200 mt-1">Akumulasi rolling 30 hari dari total {{ $count }} santri aktif.</p>
            </div>
            <div class="text-right shrink-0">
                <span class="text-5xl font-black text-white tracking-tight">{{ $avgSdi }}</span>
                <span class="text-xs text-emerald-300 block font-bold">Skala 100</span>
            </div>
        </div>

        <!-- SDI Components Grid -->
        <div class="space-y-3">
            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest">Rata-Rata Nilai Pilar Perkembangan</h4>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Ibadah -->
                <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">1. Ibadah (35%)</span>
                        <span class="text-[10px] text-slate-400">Kehadiran Kegiatan Wajib</span>
                    </div>
                    <div class="flex items-end justify-between mt-4">
                        <span class="text-3xl font-black text-slate-800">{{ $avgIbadah }}</span>
                        <span class="text-xs font-semibold px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-100">Hadir</span>
                    </div>
                </div>

                <!-- Tahfidz -->
                <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">2. Tahfidz (25%)</span>
                        <span class="text-[10px] text-slate-400">Penyelesaian Target Hafalan</span>
                    </div>
                    <div class="flex items-end justify-between mt-4">
                        <span class="text-3xl font-black text-slate-800">{{ $avgTahfidz }}</span>
                        <span class="text-xs font-semibold px-2 py-0.5 rounded bg-teal-50 text-teal-700 border border-teal-100">Setoran</span>
                    </div>
                </div>

                <!-- Disiplin -->
                <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">3. Disiplin (30%)</span>
                        <span class="text-[10px] text-slate-400">Pengurangan Pelanggaran</span>
                    </div>
                    <div class="flex items-end justify-between mt-4">
                        <span class="text-3xl font-black text-slate-800">{{ $avgDisiplin }}</span>
                        <span class="text-xs font-semibold px-2 py-0.5 rounded bg-amber-50 text-amber-700 border border-amber-100">Poin Awal 100</span>
                    </div>
                </div>

                <!-- Pembinaan -->
                <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">4. Pembinaan (10%)</span>
                        <span class="text-[10px] text-slate-400">Kondisi Kasus Aktif</span>
                    </div>
                    <div class="flex items-end justify-between mt-4">
                        <span class="text-3xl font-black text-slate-800">{{ $avgPembinaan }}</span>
                        <span class="text-xs font-semibold px-2 py-0.5 rounded bg-violet-50 text-violet-700 border border-violet-100">Bimbingan</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 30-Day Activity Details -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Tahfidz Aggregate 30 Days -->
            <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm space-y-4">
                <h4 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2">Akumulasi Tahfidz (30 Hari Terakhir)</h4>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-slate-50 border border-slate-100 rounded-xl p-4 text-center">
                        <span class="text-slate-400 text-xs block">Total Setoran Ziyadah</span>
                        <span class="text-2xl font-black text-slate-800 mt-1 block">{{ $totalZiyadah }} Halaman</span>
                        <span class="text-[10px] text-emerald-600 font-bold block mt-1">Hafalan Baru</span>
                    </div>

                    <div class="bg-slate-50 border border-slate-100 rounded-xl p-4 text-center">
                        <span class="text-slate-400 text-xs block">Total Setoran Murajaah</span>
                        <span class="text-2xl font-black text-slate-800 mt-1 block">{{ $totalMurajaah }} Halaman</span>
                        <span class="text-[10px] text-teal-600 font-bold block mt-1">Hafalan Diulang</span>
                    </div>
                </div>
            </div>

            <!-- Violations Aggregate 30 Days -->
            <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm space-y-4">
                <h4 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2">Kondisi Kedisiplinan (30 Hari Terakhir)</h4>
                
                <div class="flex items-center justify-between p-4 bg-slate-50 border border-slate-100 rounded-xl">
                    <div class="space-y-1">
                        <span class="text-slate-400 text-xs block">Total Pelanggaran Terjadi</span>
                        <span class="text-2xl font-black text-slate-800 block">{{ $totalViolations }} Kejadian</span>
                    </div>
                    <span class="h-10 w-10 bg-rose-50 text-rose-600 rounded-lg flex items-center justify-center font-bold">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </span>
                </div>
            </div>

        </div>

    </div>
</x-app-layout>
