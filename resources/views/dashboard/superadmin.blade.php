<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-slate-900 leading-tight">
            {{ __('Dashboard Super Admin') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        <!-- Quick Stats Banner -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between">
                <div class="space-y-1">
                    <span class="text-slate-400 text-xs font-bold uppercase tracking-wider block">Total Pengguna</span>
                    <span class="text-2xl font-black text-slate-800 block">{{ $totalUsers }} Pengurus</span>
                </div>
                <span class="h-10 w-10 bg-indigo-50 text-indigo-600 rounded-lg flex items-center justify-center font-bold">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a3 3 0 11-6 0 3 3 0 016 0z"/></span >
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between">
                <div class="space-y-1">
                    <span class="text-slate-400 text-xs font-bold uppercase tracking-wider block">Total Santri Master</span>
                    <span class="text-2xl font-black text-slate-800 block">{{ $totalSantri }} Terdaftar</span>
                </div>
                <span class="h-10 w-10 bg-emerald-50 text-emerald-600 rounded-lg flex items-center justify-center font-bold">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></span >
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between">
                <div class="space-y-1">
                    <span class="text-slate-400 text-xs font-bold uppercase tracking-wider block">Santri Aktif Pondok</span>
                    <span class="text-2xl font-black text-emerald-800 block">{{ $activeSantri }} Santri</span>
                </div>
                <span class="h-10 w-10 bg-emerald-100 text-emerald-800 rounded-lg flex items-center justify-center font-bold border border-emerald-200">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></span >
            </div>
        </div>

        <!-- Audit Log Activity Feed Section -->
        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm space-y-4">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <div>
                    <h4 class="text-base font-bold text-slate-900">Audit Log Log Aktivitas Sistem</h4>
                    <p class="text-xs text-slate-500 mt-0.5">Riwayat manipulasi data absensi, pelanggaran, perizinan, dan pembinaan santri.</p>
                </div>
                <span class="text-xs font-bold text-slate-400 uppercase">Spatie Activity Log</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50/75 border-b border-slate-100">
                            <th class="px-6 py-3 text-xs font-bold uppercase text-slate-500">Pengguna (Causer)</th>
                            <th class="px-6 py-3 text-xs font-bold uppercase text-slate-500">Aktivitas</th>
                            <th class="px-6 py-3 text-xs font-bold uppercase text-slate-500">Tabel (Model)</th>
                            <th class="px-6 py-3 text-xs font-bold uppercase text-slate-500">Waktu Kejadian</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($logs as $log)
                            @php
                                $modelName = class_basename($log->subject_type);
                                $eventColor = match($log->description) {
                                    'created' => 'emerald',
                                    'updated' => 'amber',
                                    'deleted' => 'rose',
                                    default => 'slate'
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="px-6 py-4">
                                    <span class="font-bold text-slate-900">{{ $log->causer->name ?? 'System' }}</span>
                                    <span class="text-xs text-slate-400 block">{{ $log->causer->email ?? '' }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-{{ $eventColor }}-50 text-{{ $eventColor }}-700 border border-{{ $eventColor }}-200 uppercase">
                                        {{ $log->description }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-bold text-slate-700">{{ $modelName }}</span>
                                    @if ($log->properties->isNotEmpty())
                                        <span class="text-[10px] text-slate-400 block font-medium">Fields: {{ implode(', ', array_keys($log->properties['attributes'] ?? [])) }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-slate-500 text-xs">
                                    {{ $log->created_at->timezone('Asia/Jakarta')->format('d M Y - H:i:s') }} WIB
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                                    Belum ada audit log aktivitas yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
