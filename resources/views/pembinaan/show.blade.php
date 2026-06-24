<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-slate-900 leading-tight">
            {{ __('Detail Kasus Bimbingan Santri') }}
        </h2>
    </x-slot>

    <div x-data="{ editing: false }" class="space-y-6">
        <!-- Header Actions -->
        <div class="flex items-center justify-between">
            <a href="{{ route('pembinaan.index') }}" class="inline-flex items-center text-slate-500 hover:text-slate-900 text-sm font-semibold transition">
                <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Daftar
            </a>

            <button @click="editing = !editing" class="inline-flex items-center justify-center px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition shadow-sm">
                <span x-show="!editing">Edit Detail Kasus</span>
                <span x-show="editing" x-cloak>Batal Edit</span>
            </button>
        </div>

        <!-- Success & Error Alerts -->
        @if (session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-100 rounded-2xl flex items-center space-x-3 text-sm text-emerald-800 font-semibold shadow-sm shadow-emerald-50">
                <svg class="h-5 w-5 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 bg-rose-50 border border-rose-100 rounded-2xl">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-rose-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-bold text-rose-800">Terdapat kesalahan penginputan data:</h3>
                        <ul class="mt-1 text-xs text-rose-700 list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <!-- Layout Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Main Content Area: Left (2 Cols) -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Display Mode -->
                <div x-show="!editing" class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 md:p-8 space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 border-b border-slate-100 pb-5">
                        <div class="space-y-1.5">
                            <div class="flex items-center space-x-2">
                                @php
                                    $statusStyle = match($pembinaan->status) {
                                        'Ditutup' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                        'Monitoring' => 'bg-amber-50 text-amber-700 border-amber-100',
                                        default => 'bg-rose-50 text-rose-700 border-rose-100'
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-bold border {{ $statusStyle }}">
                                    Kasus: {{ $pembinaan->status }}
                                </span>
                                <span class="text-xs text-slate-400 font-medium">Dibuka pada {{ $pembinaan->created_at->format('d M Y H:i') }}</span>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900">{{ $pembinaan->judul_kasus }}</h3>
                        </div>
                        
                        <!-- Student Mini Profile Link -->
                        <div class="flex items-center space-x-2.5 bg-slate-50 border border-slate-100 p-3 rounded-xl">
                            <div class="h-8 w-8 bg-emerald-800 text-white rounded-lg flex items-center justify-center font-bold text-xs">
                                {{ substr($pembinaan->student->nama ?? 'S', 0, 2) }}
                            </div>
                            <div>
                                <a href="{{ route('santri.show', $pembinaan->santri_id) }}" class="font-bold text-xs text-slate-950 hover:text-emerald-700 transition block">
                                    {{ $pembinaan->student->nama ?? 'Santri' }}
                                </a>
                                <span class="text-[10px] text-slate-400 font-bold block">Kelas {{ $pembinaan->student->kelas ?? '' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Uraian Permasalahan -->
                    <div class="space-y-2">
                        <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest">Detail & Kronologi Masalah</h4>
                        <div class="p-4 bg-slate-50 border border-slate-100 rounded-xl text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                            {{ $pembinaan->permasalahan }}
                        </div>
                    </div>
                </div>

                <!-- Edit Mode Form -->
                <div x-show="editing" x-cloak class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 md:p-8">
                    <h3 class="text-lg font-bold text-slate-900 mb-6">Ubah Detail Kasus</h3>
                    
                    <form method="POST" action="{{ route('pembinaan.update', $pembinaan->id) }}" class="space-y-5">
                        @csrf
                        @method('PUT')

                        <!-- Judul Kasus -->
                        <div>
                            <label for="edit_judul" class="block text-sm font-bold text-slate-700 mb-1.5">Judul Kasus *</label>
                            <input type="text" name="judul_kasus" id="edit_judul" value="{{ old('judul_kasus', $pembinaan->judul_kasus) }}" required class="w-full py-2 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                        </div>

                        <!-- Status Kasus -->
                        <div>
                            <label for="edit_status" class="block text-sm font-bold text-slate-700 mb-1.5">Status Kasus *</label>
                            <select name="status" id="edit_status" required class="w-full py-2 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                                <option value="Aktif" {{ old('status', $pembinaan->status) === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="Monitoring" {{ old('status', $pembinaan->status) === 'Monitoring' ? 'selected' : '' }}>Tahap Monitoring</option>
                                <option value="Ditutup" {{ old('status', $pembinaan->status) === 'Ditutup' ? 'selected' : '' }}>Ditutup / Selesai</option>
                            </select>
                        </div>

                        <!-- Permasalahan / Detail -->
                        <div>
                            <label for="edit_permasalahan" class="block text-sm font-bold text-slate-700 mb-1.5">Uraian Masalah *</label>
                            <textarea name="permasalahan" id="edit_permasalahan" rows="6" required class="w-full py-2 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">{{ old('permasalahan', $pembinaan->permasalahan) }}</textarea>
                        </div>

                        <!-- Form Submit Actions -->
                        <div class="pt-6 border-t border-slate-100 flex items-center justify-end space-x-3">
                            <button type="button" @click="editing = false" class="px-5 py-2.5 border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold rounded-xl text-sm transition">
                                Batal
                            </button>
                            <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl text-sm transition shadow-sm">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Timeline Logs Section -->
                <div class="space-y-4">
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest">Log Tindakan & Perkembangan Pembinaan</h4>

                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 md:p-8 space-y-6">
                        @if ($pembinaan->logs->count() > 0)
                            <div class="flow-root">
                                <ul class="-mb-8">
                                    @foreach ($pembinaan->logs as $index => $log)
                                        <li>
                                            <div class="relative pb-8">
                                                <!-- Line connector -->
                                                @if ($index !== $pembinaan->logs->count() - 1)
                                                    <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-slate-100" aria-hidden="true"></span>
                                                @endif
                                                
                                                <div class="relative flex space-x-4">
                                                    <!-- Icon Badge -->
                                                    <div>
                                                        <span class="h-8 w-8 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center ring-4 ring-white border border-emerald-100">
                                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                                            </svg>
                                                        </span>
                                                    </div>
                                                    
                                                    <!-- Log Content Card -->
                                                    <div class="min-w-0 flex-1 bg-slate-50 border border-slate-100 rounded-xl p-4 space-y-3">
                                                        <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                                                            <span class="text-xs font-bold text-slate-400">Pertemuan / Intervensi</span>
                                                            <span class="text-xs text-slate-500 font-bold">
                                                                {{ \Carbon\Carbon::parse($log->tanggal)->format('d M Y') }}
                                                            </span>
                                                        </div>
                                                        
                                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                                                            <div>
                                                                <span class="block font-bold text-slate-500 mb-1">Tindakan Pembinaan</span>
                                                                <p class="text-slate-700 leading-relaxed whitespace-pre-line bg-white border border-slate-100 p-2.5 rounded-lg">{{ $log->tindakan }}</p>
                                                            </div>
                                                            <div>
                                                                <span class="block font-bold text-slate-500 mb-1">Hasil & Respon Santri</span>
                                                                <p class="text-slate-700 leading-relaxed whitespace-pre-line bg-white border border-slate-100 p-2.5 rounded-lg">{{ $log->hasil }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @else
                            <div class="text-center py-8 text-slate-400">
                                <svg class="h-10 w-10 mx-auto mb-2 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                Belum ada catatan tindakan pembinaan yang dicatatkan pada kasus ini.
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            <!-- Sidebar Quick Action: Right (1 Col) -->
            <div class="space-y-6">
                
                <!-- Quick Student Summary -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 space-y-4">
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100 pb-2">Status Santri</h4>
                    
                    <div class="space-y-3.5 text-sm">
                        <div class="flex justify-between">
                            <span class="text-slate-400">Nama Santri:</span>
                            <span class="font-bold text-slate-800">{{ $pembinaan->student->nama ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Panggilan:</span>
                            <span class="font-bold text-slate-800">"{{ $pembinaan->student->nama_panggilan ?? '-' }}"</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Kelas:</span>
                            <span class="font-bold text-slate-800">{{ $pembinaan->student->jenjang ?? '-' }} - {{ $pembinaan->student->kelas ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Orang Tua/Wali:</span>
                            <span class="font-bold text-slate-800">{{ $pembinaan->student->nama_wali ?? '-' }}</span>
                        </div>
                        
                        <div class="pt-3 border-t border-slate-50">
                            <a href="{{ route('santri.show', $pembinaan->santri_id) }}" class="w-full inline-flex items-center justify-center px-4 py-2 border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold rounded-xl transition">
                                Lihat Profil Lengkap Santri
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Record Action Form -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 space-y-4">
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100 pb-2">Catat Tindakan Baru</h4>
                    
                    <form method="POST" action="{{ route('pembinaan.store-log', $pembinaan->id) }}" class="space-y-4">
                        @csrf
                        
                        <!-- Tanggal -->
                        <div>
                            <label for="log_tanggal" class="block text-xs font-bold text-slate-700 mb-1">Tanggal Pertemuan *</label>
                            <input type="date" name="tanggal" id="log_tanggal" value="{{ old('tanggal', \Carbon\Carbon::today()->format('Y-m-d')) }}" required class="w-full py-2 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-emerald-500">
                        </div>

                        <!-- Tindakan -->
                        <div>
                            <label for="log_tindakan" class="block text-xs font-bold text-slate-700 mb-1">Tindakan Pembinaan *</label>
                            <textarea name="tindakan" id="log_tindakan" rows="3" placeholder="Contoh: Konseling personal di asrama, penasihatan spiritual..." required class="w-full py-2 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-emerald-500">{{ old('tindakan') }}</textarea>
                        </div>

                        <!-- Hasil -->
                        <div>
                            <label for="log_hasil" class="block text-xs font-bold text-slate-700 mb-1">Hasil & Rekomendasi *</label>
                            <textarea name="hasil" id="log_hasil" rows="3" placeholder="Contoh: Santri bersedia memperbaiki diri, setuju melakukan setoran tambahan..." required class="w-full py-2 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-emerald-500">{{ old('hasil') }}</textarea>
                        </div>

                        <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition shadow-sm shadow-emerald-100">
                            <svg class="h-3.5 w-3.5 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                            Simpan Tindakan
                        </button>
                    </form>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
