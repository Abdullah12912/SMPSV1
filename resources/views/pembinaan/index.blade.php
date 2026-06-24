<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-slate-900 leading-tight">
            {{ __('Bimbingan Pembinaan Santri') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        <!-- Top Toolbar -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-sm text-slate-500">Rekam, tinjau, dan tindaklanjuti kasus bimbingan santri yang membutuhkan perhatian khusus.</p>
            </div>
            
            <a href="{{ route('pembinaan.create') }}" class="inline-flex items-center justify-center px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl transition duration-150 shadow-sm shadow-emerald-200">
                <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Buka Kasus Baru
            </a>
        </div>

        <!-- Status Tabs -->
        <div class="border-b border-slate-200">
            <nav class="-mb-px flex space-x-6">
                <a href="{{ route('pembinaan.index', ['status' => 'Aktif']) }}" class="border-b-2 py-4 px-1 text-sm font-bold {{ $status === 'Aktif' ? 'border-emerald-600 text-emerald-800' : 'border-transparent text-slate-400 hover:text-slate-600' }}">
                    Kasus Aktif
                </a>
                <a href="{{ route('pembinaan.index', ['status' => 'Monitoring']) }}" class="border-b-2 py-4 px-1 text-sm font-bold {{ $status === 'Monitoring' ? 'border-emerald-600 text-emerald-800' : 'border-transparent text-slate-400 hover:text-slate-600' }}">
                    Tahap Monitoring
                </a>
                <a href="{{ route('pembinaan.index', ['status' => 'Ditutup']) }}" class="border-b-2 py-4 px-1 text-sm font-bold {{ $status === 'Ditutup' ? 'border-emerald-600 text-emerald-800' : 'border-transparent text-slate-400 hover:text-slate-600' }}">
                    Kasus Ditutup
                </a>
            </nav>
        </div>

        <!-- Cases Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($cases as $case)
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-col justify-between hover:shadow-md transition">
                    <div class="space-y-4">
                        <!-- Card Header -->
                        <div class="flex items-start justify-between">
                            <div class="flex items-center space-x-2.5">
                                <div class="h-8 w-8 bg-slate-100 text-slate-800 rounded-full flex items-center justify-center font-bold text-xs">
                                    {{ substr($case->student->nama ?? '', 0, 2) }}
                                </div>
                                <div>
                                    <a href="{{ route('santri.show', $case->santri_id) }}" class="font-bold text-slate-900 hover:text-emerald-700 transition block">
                                        {{ $case->student->nama_panggilan ?? 'Santri' }}
                                    </a>
                                    <span class="text-[10px] text-slate-400 font-bold block">Kelas: {{ $case->student->kelas ?? '' }}</span>
                                </div>
                            </div>
                            
                            @php
                                $statusStyle = match($case->status) {
                                    'Ditutup' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                    'Monitoring' => 'bg-amber-50 text-amber-700 border-amber-100',
                                    default => 'bg-rose-50 text-rose-700 border-rose-100'
                                };
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold border {{ $statusStyle }}">
                                {{ $case->status }}
                            </span>
                        </div>

                        <!-- Card Case Details -->
                        <div>
                            <h3 class="font-bold text-slate-900 leading-snug">{{ $case->judul_kasus }}</h3>
                            <p class="text-xs text-slate-500 mt-1.5 line-clamp-2">{{ $case->permasalahan }}</p>
                        </div>
                    </div>

                    <!-- Card Actions -->
                    <div class="pt-4 mt-6 border-t border-slate-50 flex items-center justify-between text-xs font-semibold">
                        <span class="text-slate-400">{{ $case->logs->count() }} Tindakan tercatat</span>
                        <a href="{{ route('pembinaan.show', $case->id) }}" class="inline-flex items-center justify-center px-3 py-1.5 bg-slate-900 hover:bg-slate-800 text-white rounded-lg transition duration-150">
                            Buka Detail
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-1 md:col-span-2 lg:col-span-3 bg-white rounded-2xl border border-slate-100 p-12 text-center text-slate-400 shadow-sm">
                    <svg class="h-10 w-10 mx-auto mb-2 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    Tidak ada kasus pembinaan dengan status "{{ $status }}".
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if ($cases->hasPages())
            <div class="pt-4">
                {{ $cases->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
