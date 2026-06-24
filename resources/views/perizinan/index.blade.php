<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-slate-900 leading-tight">
            {{ __('Perizinan Keluar Santri') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        <!-- Top Toolbar -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-sm text-slate-500">Kelola dan tinjau pengajuan izin keluar, sakit, atau kepulangan santri.</p>
            </div>
            
            <a href="{{ route('perizinan.create') }}" class="inline-flex items-center justify-center px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl transition duration-150 shadow-sm shadow-emerald-200">
                <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Ajukan Perizinan
            </a>
        </div>

        <!-- Status Tabs -->
        <div class="border-b border-slate-200">
            <nav class="-mb-px flex space-x-6">
                <a href="{{ route('perizinan.index', ['status' => 'Pending']) }}" class="border-b-2 py-4 px-1 text-sm font-bold {{ $status === 'Pending' ? 'border-emerald-600 text-emerald-800' : 'border-transparent text-slate-400 hover:text-slate-600' }}">
                    Menunggu Persetujuan
                </a>
                <a href="{{ route('perizinan.index', ['status' => 'Disetujui']) }}" class="border-b-2 py-4 px-1 text-sm font-bold {{ $status === 'Disetujui' ? 'border-emerald-600 text-emerald-800' : 'border-transparent text-slate-400 hover:text-slate-600' }}">
                    Disetujui
                </a>
                <a href="{{ route('perizinan.index', ['status' => 'Ditolak']) }}" class="border-b-2 py-4 px-1 text-sm font-bold {{ $status === 'Ditolak' ? 'border-emerald-600 text-emerald-800' : 'border-transparent text-slate-400 hover:text-slate-600' }}">
                    Ditolak
                </a>
            </nav>
        </div>

        <!-- Leave Requests Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse ($perizinans as $perizinan)
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-col justify-between hover:shadow-md transition">
                    <div class="space-y-4">
                        <!-- Card Header -->
                        <div class="flex items-start justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="h-9 w-9 bg-slate-100 text-slate-700 font-bold rounded-full flex items-center justify-center text-xs">
                                    {{ substr($perizinan->student->nama ?? '', 0, 2) }}
                                </div>
                                <div>
                                    <a href="{{ route('santri.show', $perizinan->santri_id) }}" class="font-bold text-slate-900 hover:text-emerald-700 transition">
                                        {{ $perizinan->student->nama ?? 'Santri' }}
                                    </a>
                                    <span class="text-[10px] text-slate-400 font-bold block">Kelas: {{ $perizinan->student->kelas ?? '' }}</span>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                {{ $perizinan->jenis }}
                            </span>
                        </div>

                        <!-- Card Details -->
                        <div class="space-y-2 text-xs border-t border-slate-50 pt-3">
                            <div class="flex justify-between">
                                <span class="text-slate-400">Durasi Izin</span>
                                <span class="font-bold text-slate-800">{{ $perizinan->tanggal_mulai->format('d M') }} s/d {{ $perizinan->tanggal_selesai->format('d M Y') }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block mb-1">Alasan Pengajuan</span>
                                <p class="text-slate-600 bg-slate-50 p-2.5 rounded-lg border border-slate-100 italic">"{{ $perizinan->alasan }}"</p>
                            </div>
                        </div>
                    </div>

                    <!-- Card Actions based on Status and User Roles -->
                    <div class="pt-4 mt-4 border-t border-slate-50 flex items-center justify-between gap-2 text-xs">
                        @if ($perizinan->status === 'Pending')
                            @if (auth()->user()->hasAnyRole(['Super Admin', 'Mudir', 'Kepala Sekolah']))
                                <form method="POST" action="{{ route('perizinan.reject', $perizinan->id) }}" class="w-1/2">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="w-full py-2 border border-slate-200 text-rose-600 hover:bg-rose-50 font-bold rounded-lg transition duration-150">
                                        Tolak Izin
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('perizinan.approve', $perizinan->id) }}" class="w-1/2">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="w-full py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg transition duration-150 shadow-sm">
                                        Setujui
                                    </button>
                                </form>
                            @else
                                <span class="text-slate-400 italic block py-1.5">Menunggu konfirmasi Pimpinan...</span>
                            @endif
                        @else
                            <div class="flex items-center justify-between w-full">
                                <span class="text-slate-400">Diproses oleh</span>
                                <span class="font-bold text-slate-800">{{ $perizinan->approver->name ?? 'System' }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-1 md:col-span-2 bg-white rounded-2xl border border-slate-100 p-12 text-center text-slate-400 shadow-sm">
                    <svg class="h-10 w-10 mx-auto mb-2 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Tidak ada permohonan izin dengan status "{{ $status }}".
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if ($perizinans->hasPages())
            <div class="pt-4">
                {{ $perizinans->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
