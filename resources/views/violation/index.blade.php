<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-slate-900 leading-tight">
            {{ __('Data Pelanggaran Santri') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        <!-- Top Toolbar Actions -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-sm text-slate-500">Pantau seluruh catatan pelanggaran santri (manual maupun otomatis dari absensi harian).</p>
            </div>
            
            <a href="{{ route('violation.create') }}" class="inline-flex items-center justify-center px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl transition duration-150 shadow-sm shadow-emerald-200">
                <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Catat Pelanggaran Manual
            </a>
        </div>

        <!-- Search Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
            <form method="GET" action="{{ route('violation.index') }}" class="flex gap-4">
                <div class="relative flex-1">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama santri atau NIS..." class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                </div>
                <button type="submit" class="px-6 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-xl transition duration-150 shrink-0">
                    Cari
                </button>
            </form>
        </div>

        <!-- Violations Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50/75 border-b border-slate-100">
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Santri</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Pelanggaran</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 text-center">Keparahan</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 text-center">Poin Disiplin</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 text-center">SDI Penalti</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 text-center">Sumber</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($violations as $vio)
                            @php
                                $severityStyle = match($vio->type->severity ?? '') {
                                    'Berat' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    'Sedang' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    default => 'bg-slate-100 text-slate-700 border-slate-200'
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="px-6 py-4">
                                    <a href="{{ route('santri.show', $vio->santri_id) }}" class="font-bold text-slate-900 hover:text-emerald-700 transition block">
                                        {{ $vio->student->nama ?? 'Santri' }}
                                    </a>
                                    <span class="text-xs text-slate-400 block font-medium">NIS: {{ $vio->student->nis ?? '' }} • Kelas: {{ $vio->student->kelas ?? '' }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-bold text-slate-800 block">{{ $vio->type->name ?? 'Pelanggaran' }}</span>
                                    <span class="text-xs text-slate-500 italic block mt-0.5">"{{ $vio->notes }}"</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $severityStyle }}">
                                        {{ $vio->type->severity ?? 'Sedang' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="font-bold text-amber-600">{{ $vio->type->discipline_points ?? 0 }}</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="font-black text-rose-600">-{{ $vio->type->sdi_penalty ?? 0 }}</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $vio->attendance_id ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                        {{ $vio->attendance_id ? 'Otomatis' : 'Manual' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <form method="POST" action="{{ route('violation.destroy', $vio->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan pelanggaran ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-500 hover:text-rose-700 text-xs font-bold hover:underline transition">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                    <svg class="h-10 w-10 mx-auto mb-2 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    Tidak ada data pelanggaran tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if ($violations->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $violations->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
