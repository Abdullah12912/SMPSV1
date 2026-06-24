<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-slate-900 leading-tight">
            {{ __('Presensi Sesi Kegiatan') }}
        </h2>
    </x-slot>

    <div class="space-y-6" x-data="{ searchQuery: '' }">
        <!-- Back Navigation & Info -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-5 rounded-2xl shadow-sm border border-slate-100">
            <div class="space-y-1">
                <div class="flex items-center space-x-2">
                    <a href="{{ route('session.index', ['date' => $session->date->format('Y-m-d')]) }}" class="inline-flex items-center text-slate-500 hover:text-slate-900 text-sm font-semibold transition">
                        <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Kembali ke Sesi
                    </a>
                </div>
                <h3 class="text-lg font-bold text-slate-900 leading-tight">Sesi: {{ $session->template->name }}</h3>
                <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider block">Tanggal: {{ $session->date->format('d M Y') }}</span>
            </div>

            <!-- Instant Client Search Input -->
            <div class="relative w-full sm:w-64">
                <input type="text" x-model="searchQuery" placeholder="Cari nama santri..." class="w-full pl-9 pr-4 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </span>
            </div>
        </div>

        <!-- Attendance Sheet Wrapper -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="divide-y divide-slate-100">
                
                @php $studentCount = 0; @endphp
                @foreach ($attendances as $attendance)
                    @php $studentCount++; @endphp
                    <!-- Student Row Component -->
                    <div 
                        x-data="{ 
                            status: '{{ $attendance->status }}', 
                            loading: false,
                            async setStatus(newStatus) {
                                if (this.status === newStatus || this.loading) return;
                                this.loading = true;
                                try {
                                    let response = await fetch('{{ route('attendance.update-status', $attendance->id) }}', {
                                        method: 'PATCH',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                            'Accept': 'application/json'
                                        },
                                        body: JSON.stringify({ status: newStatus })
                                    });
                                    let data = await response.json();
                                    if (data.success) {
                                        this.status = newStatus;
                                    } else {
                                        alert('Gagal memperbarui absensi.');
                                    }
                                } catch(e) {
                                    alert('Terjadi kesalahan jaringan.');
                                } finally {
                                    this.loading = false;
                                }
                            }
                        }"
                        x-show="searchQuery === '' || '{{ strtolower($attendance->student->nama) }}'.includes(searchQuery.toLowerCase()) || '{{ strtolower($attendance->student->nama_panggilan) }}'.includes(searchQuery.toLowerCase()) || '{{ $attendance->student->nis }}'.includes(searchQuery)"
                        class="p-4 flex flex-col md:flex-row md:items-center justify-between gap-3 hover:bg-slate-50/50 transition relative"
                    >
                        <!-- Left: Student Info -->
                        <div class="flex items-center space-x-3 min-w-0">
                            <div class="h-9 w-9 bg-slate-100 text-slate-700 font-bold rounded-full flex items-center justify-center text-xs shrink-0">
                                {{ substr($attendance->student->nama, 0, 2) }}
                            </div>
                            <div class="truncate">
                                <a href="{{ route('santri.show', $attendance->student_id) }}" class="text-sm font-bold text-slate-900 hover:text-emerald-700 transition block truncate">
                                    {{ $attendance->student->nama }}
                                </a>
                                <span class="text-[10px] text-slate-400 font-medium uppercase tracking-wider block">NIS: {{ $attendance->student->nis }} • Kelas: {{ $attendance->student->kelas }}</span>
                            </div>
                        </div>

                        <!-- Right: Touch Status Buttons -->
                        <div class="flex flex-wrap items-center gap-1.5 self-end md:self-auto shrink-0 relative">
                            <!-- Loading overlay -->
                            <div x-show="loading" class="absolute inset-0 bg-white/70 flex items-center justify-center z-10" x-cloak>
                                <svg class="animate-spin h-5 w-5 text-emerald-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </div>

                            <!-- Hadir Button -->
                            <button 
                                type="button" 
                                @click="setStatus('Hadir')"
                                :class="status === 'Hadir' ? 'bg-emerald-600 text-white font-extrabold shadow-sm shadow-emerald-100' : 'bg-slate-50 text-slate-600 border border-slate-200 hover:bg-slate-100'"
                                class="px-3.5 py-2.5 md:py-2 text-xs font-semibold rounded-xl transition duration-150 active:scale-95"
                            >
                                Hadir
                            </button>

                            <!-- Terlambat Button -->
                            <button 
                                type="button" 
                                @click="setStatus('Terlambat')"
                                :class="status === 'Terlambat' ? 'bg-amber-500 text-white font-extrabold shadow-sm shadow-amber-100' : 'bg-slate-50 text-slate-600 border border-slate-200 hover:bg-slate-100'"
                                class="px-3.5 py-2.5 md:py-2 text-xs font-semibold rounded-xl transition duration-150 active:scale-95"
                            >
                                Terlambat
                            </button>

                            <!-- Izin Button -->
                            <button 
                                type="button" 
                                @click="setStatus('Izin')"
                                :class="status === 'Izin' ? 'bg-blue-600 text-white font-extrabold shadow-sm shadow-blue-100' : 'bg-slate-50 text-slate-600 border border-slate-200 hover:bg-slate-100'"
                                class="px-3.5 py-2.5 md:py-2 text-xs font-semibold rounded-xl transition duration-150 active:scale-95"
                            >
                                Izin
                            </button>

                            <!-- Sakit Button -->
                            <button 
                                type="button" 
                                @click="setStatus('Sakit')"
                                :class="status === 'Sakit' ? 'bg-indigo-600 text-white font-extrabold shadow-sm shadow-indigo-100' : 'bg-slate-50 text-slate-600 border border-slate-200 hover:bg-slate-100'"
                                class="px-3.5 py-2.5 md:py-2 text-xs font-semibold rounded-xl transition duration-150 active:scale-95"
                            >
                                Sakit
                            </button>

                            <!-- Bolos Button -->
                            <button 
                                type="button" 
                                @click="setStatus('Bolos')"
                                :class="status === 'Bolos' ? 'bg-rose-600 text-white font-extrabold shadow-sm shadow-rose-100' : 'bg-slate-50 text-slate-600 border border-slate-200 hover:bg-slate-100'"
                                class="px-3.5 py-2.5 md:py-2 text-xs font-semibold rounded-xl transition duration-150 active:scale-95"
                            >
                                Bolos
                            </button>
                        </div>
                    </div>
                @endforeach

                @if ($studentCount === 0)
                    <div class="p-12 text-center text-slate-400">
                        Tidak ada santri aktif dalam sistem untuk diabsenkan.
                    </div>
                @endif

            </div>
        </div>

    </div>
</x-app-layout>
