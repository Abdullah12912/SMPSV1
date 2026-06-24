<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-slate-900 leading-tight">
            {{ __('Dashboard Strategis Mudir') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        <!-- Top Banner: Overall School SDI and Alert summary -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Left: Avg SDI Card -->
            <div class="bg-gradient-to-r from-emerald-800 to-emerald-950 p-6 rounded-2xl text-white shadow-md flex flex-col justify-between col-span-1 lg:col-span-1">
                <div>
                    <span class="text-xs uppercase font-extrabold tracking-widest text-emerald-300">Rata-Rata SDI Pondok</span>
                    <h3 class="text-lg font-bold mt-1">Student Development Index</h3>
                </div>
                <div class="flex items-end justify-between mt-6">
                    <span class="text-4xl font-black text-white tracking-tight">{{ $avgSdi }}</span>
                    <span class="text-xs text-emerald-300 font-bold bg-white/10 px-2 py-0.5 rounded">Total {{ $count }} Santri</span>
                </div>
            </div>

            <!-- Right: EWS Alert Summary Counters -->
            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm col-span-1 lg:col-span-2 flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Early Warning System (EWS)</span>
                    <h3 class="text-sm font-bold text-slate-800 mt-0.5">Akumulasi Status Peringatan Santri</h3>
                </div>
                
                <div class="grid grid-cols-2 gap-4 mt-4">
                    <div class="bg-rose-50 border border-rose-100 rounded-xl p-4 flex items-center justify-between">
                        <div class="space-y-0.5">
                            <span class="text-rose-800 text-xs font-bold block">Alert Merah</span>
                            <span class="text-[10px] text-slate-400 block font-medium">Prioritas Tinggi</span>
                        </div>
                        <span class="text-3xl font-black text-rose-600">{{ $redAlerts }}</span>
                    </div>

                    <div class="bg-amber-50 border border-amber-100 rounded-xl p-4 flex items-center justify-between">
                        <div class="space-y-0.5">
                            <span class="text-amber-800 text-xs font-bold block">Alert Kuning</span>
                            <span class="text-[10px] text-slate-400 block font-medium">Bimbingan Ringan</span>
                        </div>
                        <span class="text-3xl font-black text-amber-600">{{ $yellowAlerts }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Priority Counseling Registry (Proactive Action List) -->
        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm space-y-4">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <div>
                    <h4 class="text-base font-bold text-slate-900">Daftar Prioritas Bimbingan Pembinaan</h4>
                    <p class="text-xs text-slate-500 mt-0.5">Santri dengan status warning terendah yang memerlukan tindakan preventif segera.</p>
                </div>
                <span class="text-xs font-bold text-slate-400 uppercase">Top 10 Santri</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50/75 border-b border-slate-100">
                            <th class="px-6 py-3 text-xs font-bold uppercase text-slate-500">Nama & Kelas</th>
                            <th class="px-6 py-3 text-xs font-bold uppercase text-slate-500 text-center">SDI Rolling</th>
                            <th class="px-6 py-3 text-xs font-bold uppercase text-slate-500 text-center">Status</th>
                            <th class="px-6 py-3 text-xs font-bold uppercase text-slate-500">Alasan Pemicu</th>
                            <th class="px-6 py-3 text-xs font-bold uppercase text-slate-500 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($priorityList as $item)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="h-8 w-8 bg-slate-100 text-slate-800 rounded-full flex items-center justify-center font-bold text-xs shrink-0">
                                            {{ substr($item['student']->nama, 0, 2) }}
                                        </div>
                                        <div>
                                            <a href="{{ route('santri.show', $item['student']->id) }}" class="font-bold text-slate-900 hover:text-emerald-700 transition">
                                                {{ $item['student']->nama }}
                                            </a>
                                            <span class="text-xs text-slate-400 block font-medium">Kelas: {{ $item['student']->jenjang }} - {{ $item['student']->kelas }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="font-black text-slate-800">{{ $item['sdi'] }}</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @php
                                        $badgeStyle = $item['status'] === 'Merah' ? 'bg-rose-100 text-rose-800 border-rose-200' : 'bg-amber-100 text-amber-800 border-amber-200';
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $badgeStyle }}">
                                        {{ $item['status'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-xs text-slate-600 font-medium">{{ $item['reason'] }}</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('santri.show', $item['student']->id) }}" class="inline-flex items-center px-3 py-1.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-lg transition duration-150">
                                        Buka Pembinaan
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                                    <svg class="h-12 w-12 mx-auto mb-2 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                    Nihil. Belum ada santri yang masuk dalam daftar prioritas pembinaan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
