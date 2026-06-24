<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-slate-900 leading-tight">
            {{ __('Ajukan Perizinan Keluar Santri') }}
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto space-y-6">
        <div class="flex items-center space-x-2">
            <a href="{{ route('perizinan.index') }}" class="inline-flex items-center text-slate-500 hover:text-slate-900 text-sm font-semibold transition">
                <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Daftar
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 md:p-8">
            <h3 class="text-lg font-bold text-slate-900 mb-6">Form Permohonan Izin Santri</h3>
            
            <form method="POST" action="{{ route('perizinan.store') }}" class="space-y-5">
                @csrf

                <!-- Pilih Santri -->
                <div>
                    <label for="santri_id" class="block text-sm font-bold text-slate-700 mb-1.5">Nama Santri *</label>
                    <select name="santri_id" id="santri_id" required class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                        <option value="">-- Pilih Santri --</option>
                        @foreach ($students as $student)
                            <option value="{{ $student->id }}">{{ $student->nama }} (Kelas: {{ $student->kelas }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Jenis Izin -->
                <div>
                    <label for="jenis" class="block text-sm font-bold text-slate-700 mb-1.5">Jenis Perizinan *</label>
                    <select name="jenis" id="jenis" required class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                        <option value="">-- Pilih Jenis --</option>
                        <option value="Izin Pulang">Izin Pulang (Kembali ke rumah)</option>
                        <option value="Izin Sakit">Izin Sakit (Perawatan luar pondok)</option>
                        <option value="Izin Kegiatan Sekolah">Izin Kegiatan Sekolah</option>
                        <option value="Izin Keluarga">Izin Keluarga</option>
                    </select>
                </div>

                <!-- Durasi Tanggal -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="tanggal_mulai" class="block text-sm font-bold text-slate-700 mb-1.5">Mulai Tanggal *</label>
                        <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ old('tanggal_mulai', Carbon\Carbon::today()->format('Y-m-d')) }}" required class="w-full py-2 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                    </div>
                    <div>
                        <label for="tanggal_selesai" class="block text-sm font-bold text-slate-700 mb-1.5">Hingga Tanggal *</label>
                        <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ old('tanggal_selesai', Carbon\Carbon::today()->format('Y-m-d')) }}" required class="w-full py-2 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                    </div>
                </div>

                <!-- Alasan Izin -->
                <div>
                    <label for="alasan" class="block text-sm font-bold text-slate-700 mb-1.5">Alasan Pengajuan / Keterangan *</label>
                    <textarea name="alasan" id="alasan" rows="4" placeholder="Tulis alasan izin secara detail dan jelas..." required class="w-full py-2 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500"></textarea>
                </div>

                <!-- Form Submit Actions -->
                <div class="pt-6 border-t border-slate-100 flex items-center justify-end space-x-3">
                    <a href="{{ route('perizinan.index') }}" class="px-5 py-2.5 border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold rounded-xl text-sm transition">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl text-sm transition shadow-sm">
                        Ajukan Izin
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
