<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-slate-900 leading-tight">
            {{ __('Absensi Kegiatan Harian') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        <div>
            <p class="text-sm text-slate-500">Buka sesi absensi baru atau edit daftar kehadiran santri pada tanggal terpilih.</p>
        </div>

        <!-- Date Filter Card & New Session Trigger -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Left: Filter Date Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 lg:col-span-1">
                <h3 class="text-sm font-bold text-slate-900 mb-4">Pilih Tanggal Sesi</h3>
                <form method="GET" action="{{ route('session.index') }}" class="space-y-4">
                    <div>
                        <label for="date" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Tanggal</label>
                        <input type="date" name="date" id="date" value="{{ $date }}" class="w-full py-2 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                    </div>
                    <button type="submit" class="w-full py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-xl transition duration-150">
                        Cari Sesi
                    </button>
                </form>
            </div>

            <!-- Right: Open New Session Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 lg:col-span-2">
                <h3 class="text-sm font-bold text-slate-900 mb-4">Buka Sesi Kegiatan Baru</h3>
                <form method="POST" action="{{ route('session.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @csrf
                    <input type="hidden" name="date" value="{{ $date }}">
                    
                    <div>
                        <label for="activity_template_id" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Kegiatan</label>
                        <select name="activity_template_id" id="activity_template_id" required class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                            <option value="">-- Pilih Kegiatan --</option>
                            @foreach ($templates as $tpl)
                                <option value="{{ $tpl->id }}">{{ $tpl->name }} {{ $tpl->is_mandatory ? '(Wajib)' : '(Pilihan)' }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="notes" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Catatan Tambahan (Opsional)</label>
                        <input type="text" name="notes" id="notes" placeholder="Contoh: Hujan gerimis, ustadz berhalangan" class="w-full py-2 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                    </div>

                    <div class="sm:col-span-2 pt-2">
                        <button type="submit" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl transition duration-150 shadow-sm shadow-emerald-100">
                            Buka Absensi Sesi
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sessions List Section -->
        <div class="space-y-4">
            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest">Sesi Terdaftar pada {{ Carbon\Carbon::parse($date)->format('d M Y') }}</h4>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($sessions as $session)
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex flex-col justify-between hover:shadow-md transition">
                        <div class="space-y-3 mb-6">
                            <div class="flex items-center justify-between">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $session->template->is_mandatory ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                    {{ $session->template->is_mandatory ? 'Kegiatan Wajib' : 'Kegiatan Pilihan' }}
                                </span>
                                <span class="text-xs font-medium text-slate-400">{{ $session->created_at->format('H:i') }} WIB</span>
                            </div>
                            
                            <div>
                                <h3 class="text-lg font-bold text-slate-900 leading-snug">{{ $session->template->name }}</h3>
                                @if ($session->notes)
                                    <p class="text-xs text-slate-500 mt-1 italic">Note: "{{ $session->notes }}"</p>
                                @endif
                            </div>

                            <div class="flex items-center space-x-2 text-xs font-medium text-slate-500 pt-2 border-t border-slate-50">
                                <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                <span>{{ $session->attendances_count }} Santri terabsen</span>
                            </div>
                        </div>

                        <a href="{{ route('session.show', $session->id) }}" class="w-full inline-flex items-center justify-center py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition duration-150 shadow-sm">
                            Buka Lembar Absen
                        </a>
                    </div>
                @empty
                    <div class="col-span-1 md:col-span-2 lg:col-span-3 bg-white rounded-2xl border border-slate-100 p-12 text-center text-slate-400 shadow-sm">
                        <svg class="h-10 w-10 mx-auto mb-2 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Belum ada sesi absensi yang dibuka untuk tanggal ini.
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</x-app-layout>
