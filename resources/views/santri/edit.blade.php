<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-slate-900 leading-tight">
            {{ __('Edit Data Santri') }}
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto space-y-6">
        <div class="flex items-center space-x-2">
            <a href="{{ route('santri.index') }}" class="inline-flex items-center text-slate-500 hover:text-slate-900 text-sm font-semibold transition">
                <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Daftar
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 md:p-8">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-slate-900">Form Pembaruan Data Santri</h3>
                
                @if ($student->is_active)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 border border-emerald-200">
                        Status: Aktif
                    </span>
                @else
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-100 text-rose-800 border border-rose-200">
                        Status: Nonaktif (Keluar sejak {{ $student->left_at?->format('d M Y') }})
                    </span>
                @endif
            </div>
            
            <form method="POST" action="{{ route('santri.update', $student->id) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Section 1: Identitas Pribadi -->
                <div class="space-y-4">
                    <span class="block text-xs font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100 pb-2">1. Identitas Pribadi</span>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="nis" class="block text-sm font-bold text-slate-700 mb-1.5">NIS (Nomor Induk) *</label>
                            <input type="text" name="nis" id="nis" value="{{ old('nis', $student->nis) }}" required class="w-full py-2 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                        </div>
                        <div class="md:col-span-2">
                            <label for="nama" class="block text-sm font-bold text-slate-700 mb-1.5">Nama Lengkap *</label>
                            <input type="text" name="nama" id="nama" value="{{ old('nama', $student->nama) }}" required class="w-full py-2 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="nama_panggilan" class="block text-sm font-bold text-slate-700 mb-1.5">Nama Panggilan *</label>
                            <input type="text" name="nama_panggilan" id="nama_panggilan" value="{{ old('nama_panggilan', $student->nama_panggilan) }}" required class="w-full py-2 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                        </div>
                        <div>
                            <label for="tempat_lahir" class="block text-sm font-bold text-slate-700 mb-1.5">Tempat Lahir *</label>
                            <input type="text" name="tempat_lahir" id="tempat_lahir" value="{{ old('tempat_lahir', $student->tempat_lahir) }}" required class="w-full py-2 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                        </div>
                        <div>
                            <label for="tanggal_lahir" class="block text-sm font-bold text-slate-700 mb-1.5">Tanggal Lahir *</label>
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="{{ old('tanggal_lahir', $student->tanggal_lahir?->format('Y-m-d')) }}" required class="w-full py-2 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                        </div>
                    </div>
                </div>

                <!-- Section 2: Pembagian Kelas & Status Keaktifan -->
                <div class="space-y-4 pt-4">
                    <span class="block text-xs font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100 pb-2">2. Kelas & Status Keaktifan</span>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="jenjang" class="block text-sm font-bold text-slate-700 mb-1.5">Jenjang *</label>
                            <select name="jenjang" id="jenjang" required class="w-full py-2 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                                <option value="SMP" {{ old('jenjang', $student->jenjang) === 'SMP' ? 'selected' : '' }}>SMP</option>
                                <option value="SMA" {{ old('jenjang', $student->jenjang) === 'SMA' ? 'selected' : '' }}>SMA</option>
                            </select>
                        </div>
                        <div>
                            <label for="kelas" class="block text-sm font-bold text-slate-700 mb-1.5">Kelas *</label>
                            <input type="text" name="kelas" id="kelas" value="{{ old('kelas', $student->kelas) }}" required class="w-full py-2 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                        </div>
                        <div>
                            <label for="is_active" class="block text-sm font-bold text-slate-700 mb-1.5">Status Keaktifan *</label>
                            <select name="is_active" id="is_active" required class="w-full py-2 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                                <option value="1" {{ old('is_active', $student->is_active) == 1 ? 'selected' : '' }}>Aktif (Belajar di Pondok)</option>
                                <option value="0" {{ old('is_active', $student->is_active) == 0 ? 'selected' : '' }}>Nonaktif / Keluar</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Kontak Wali -->
                <div class="space-y-4 pt-4">
                    <span class="block text-xs font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100 pb-2">3. Data Orang Tua / Wali</span>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="nama_wali" class="block text-sm font-bold text-slate-700 mb-1.5">Nama Wali *</label>
                            <input type="text" name="nama_wali" id="nama_wali" value="{{ old('nama_wali', $student->nama_wali) }}" required class="w-full py-2 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                        </div>
                        <div>
                            <label for="nomor_wali" class="block text-sm font-bold text-slate-700 mb-1.5">Nomor Telepon Wali *</label>
                            <input type="text" name="nomor_wali" id="nomor_wali" value="{{ old('nomor_wali', $student->nomor_wali) }}" required class="w-full py-2 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                        </div>
                    </div>
                </div>

                <!-- Section 4: Target Harian -->
                <div class="space-y-4 pt-4">
                    <span class="block text-xs font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100 pb-2">4. Target Setoran Tahfidz Harian</span>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="target_ziyadah_harian" class="block text-sm font-bold text-slate-700 mb-1.5">Target Ziyadah Harian (Halaman) *</label>
                            <input type="number" step="0.1" name="target_ziyadah_harian" id="target_ziyadah_harian" value="{{ old('target_ziyadah_harian', $student->target_ziyadah_harian) }}" required class="w-full py-2 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                        </div>
                        <div>
                            <label for="target_murajaah_harian" class="block text-sm font-bold text-slate-700 mb-1.5">Target Murajaah Harian (Halaman) *</label>
                            <input type="number" step="0.1" name="target_murajaah_harian" id="target_murajaah_harian" value="{{ old('target_murajaah_harian', $student->target_murajaah_harian) }}" required class="w-full py-2 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                        </div>
                    </div>
                </div>

                <!-- Form Submit Actions -->
                <div class="pt-6 border-t border-slate-100 flex items-center justify-end space-x-3">
                    <a href="{{ route('santri.index') }}" class="px-5 py-2.5 border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold rounded-xl text-sm transition">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl text-sm transition shadow-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
