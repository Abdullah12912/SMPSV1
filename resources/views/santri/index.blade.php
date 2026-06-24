<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-slate-900 leading-tight">
            {{ __('Daftar Santri') }}
        </h2>
    </x-slot>

    <div x-data="{ openImport: false }" class="space-y-6">
        <!-- Top Toolbar Actions -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-sm text-slate-500">Kelola data santri aktif dan lakukan pemantauan indeks perkembangan secara terpusat.</p>
            </div>
            
            <div class="flex items-center space-x-3 self-end sm:self-auto">
                <button @click="openImport = true" class="inline-flex items-center justify-center px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-xl transition duration-150 shadow-sm border border-slate-200">
                    <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                    </svg>
                    Impor CSV
                </button>
                
                <a href="{{ route('santri.create') }}" class="inline-flex items-center justify-center px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl transition duration-150 shadow-sm shadow-emerald-200">
                    <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Santri
                </a>
            </div>
        </div>

        <!-- Filters & Search Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
            <form method="GET" action="{{ route('santri.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <!-- Search Input -->
                <div class="lg:col-span-2">
                    <label for="search" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Pencarian</label>
                    <div class="relative">
                        <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Cari Nama, Panggilan, NIS..." class="w-full pl-10 pr-4 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </span>
                    </div>
                </div>

                <!-- Jenjang Filter -->
                <div>
                    <label for="jenjang" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Jenjang</label>
                    <select name="jenjang" id="jenjang" class="w-full py-2 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                        <option value="">Semua Jenjang</option>
                        <option value="SMP" {{ request('jenjang') === 'SMP' ? 'selected' : '' }}>SMP</option>
                        <option value="SMA" {{ request('jenjang') === 'SMA' ? 'selected' : '' }}>SMA</option>
                    </select>
                </div>

                <!-- Kelas Filter -->
                <div>
                    <label for="kelas" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Kelas</label>
                    <select name="kelas" id="kelas" class="w-full py-2 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                        <option value="">Semua Kelas</option>
                        @foreach ($classes as $cls)
                            <option value="{{ $cls }}" {{ request('kelas') == $cls ? 'selected' : '' }}>{{ $cls }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Action Button -->
                <div class="flex items-end">
                    <button type="submit" class="w-full py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-xl transition duration-150">
                        Terapkan Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Student Listing Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/75 border-b border-slate-100">
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">NIS & Nama</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Kelas</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 text-center">SDI Rolling 30D</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 text-center">EWS Alert</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($students as $student)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="px-6 py-4.5">
                                    <div class="flex items-center space-x-3">
                                        <div class="h-9 w-9 bg-emerald-50 text-emerald-800 rounded-full flex items-center justify-center font-bold text-xs border border-emerald-100 shrink-0">
                                            {{ substr($student->nama, 0, 2) }}
                                        </div>
                                        <div>
                                            <a href="{{ route('santri.show', $student->id) }}" class="font-bold text-slate-900 hover:text-emerald-700 block transition">
                                                {{ $student->nama }}
                                            </a>
                                            <span class="text-xs text-slate-400 font-medium">NIS: {{ $student->nis }} • "{{ $student->nama_panggilan }}"</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4.5">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ $student->jenjang }} {{ $student->kelas }}
                                    </span>
                                </td>
                                <td class="px-6 py-4.5 text-center">
                                    @php
                                        $sdi = $student->sdi_data['sdi'] ?? 0;
                                        $sdiColor = match(true) {
                                            $sdi >= 85 => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            $sdi >= 70 => 'bg-amber-50 text-amber-700 border-amber-200',
                                            default => 'bg-rose-50 text-rose-700 border-rose-200'
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-extrabold border {{ $sdiColor }}">
                                        {{ $sdi }}
                                    </span>
                                </td>
                                <td class="px-6 py-4.5 text-center">
                                    @php
                                        $status = $student->sdi_data['alert_status'] ?? 'Aman';
                                        $badgeStyle = match($status) {
                                            'Merah' => 'bg-rose-100 text-rose-800 border-rose-200 animate-pulse',
                                            'Kuning' => 'bg-amber-100 text-amber-800 border-amber-200',
                                            default => 'bg-emerald-100 text-emerald-800 border-emerald-200'
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $badgeStyle }}">
                                        <span class="h-2 w-2 rounded-full mr-1.5 {{ match($status){ 'Merah' => 'bg-rose-600', 'Kuning' => 'bg-amber-500', default => 'bg-emerald-500' } }}"></span>
                                        {{ $status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4.5 text-right space-x-2">
                                    <a href="{{ route('santri.show', $student->id) }}" class="inline-flex items-center text-slate-500 hover:text-emerald-800 text-sm font-bold transition">
                                        Detail
                                    </a>
                                    <a href="{{ route('santri.edit', $student->id) }}" class="inline-flex items-center text-slate-500 hover:text-slate-900 text-sm font-bold transition">
                                        Edit
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                                    <svg class="h-12 w-12 mx-auto mb-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    Data santri tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination area -->
            @if ($students->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $students->links() }}
                </div>
            @endif
        </div>

        <!-- AlpineJS Modal Import CSV -->
        <div x-show="openImport" class="fixed inset-0 overflow-y-auto z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" x-cloak>
            <div @click.away="openImport = false" class="w-full max-w-md bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden animate-fade-in-up" x-data="{ fileName: '' }">
                <!-- Modal Header -->
                <div class="bg-slate-50 border-b border-slate-100 px-6 py-4 flex items-center justify-between">
                    <h3 class="text-base font-bold text-slate-950">Bulk Import Santri via CSV</h3>
                    <button @click="openImport = false" class="text-slate-400 hover:text-slate-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Modal Body -->
                <form method="POST" action="{{ route('santri.import-csv') }}" enctype="multipart/form-data" class="p-6 space-y-4">
                    @csrf
                    
                    <div class="p-4 bg-amber-50 border border-amber-200 text-amber-900 rounded-xl text-xs space-y-2">
                        <span class="font-bold block">📄 Format Kolom CSV Harus Sesuai:</span>
                        <code class="block bg-amber-100 p-1.5 rounded text-slate-800 overflow-x-auto whitespace-nowrap">nis,nama,nama_panggilan,tempat_lahir,tanggal_lahir,jenjang,kelas,nama_wali,nomor_wali,[target_ziyadah_harian],[target_murajaah_harian]</code>
                        <span class="block italic">*Jenjang harus diisi: "SMP" atau "SMA"</span>
                    </div>

                    <!-- File Drag / Select Box -->
                    <div class="relative border-2 border-dashed border-slate-200 hover:border-emerald-500 rounded-xl p-8 text-center cursor-pointer transition">
                        <input type="file" name="csv_file" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept=".csv" @change="fileName = $event.target.files[0].name">
                        <div class="space-y-2">
                            <svg class="h-8 w-8 mx-auto text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span class="block text-sm font-bold text-slate-700" x-text="fileName || 'Pilih File CSV'"></span>
                            <span class="block text-xs text-slate-400">Klik untuk menjelajah file (.csv)</span>
                        </div>
                    </div>

                    <!-- Modal Actions -->
                    <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                        <button type="button" @click="openImport = false" class="px-4 py-2 border border-slate-200 text-slate-700 font-semibold rounded-xl text-sm hover:bg-slate-50 transition">Batal</button>
                        <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl text-sm transition">Mulai Impor</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
