<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-slate-900 leading-tight">
            {{ __('Buka Kasus Pembinaan Baru') }}
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto space-y-6">
        <div class="flex items-center space-x-2">
            <a href="{{ route('pembinaan.index') }}" class="inline-flex items-center text-slate-500 hover:text-slate-900 text-sm font-semibold transition">
                <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Daftar
            </a>
        </div>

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

        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 md:p-8">
            <h3 class="text-lg font-bold text-slate-900 mb-6">Form Pembukaan Kasus Bimbingan</h3>
            
            <form method="POST" action="{{ route('pembinaan.store') }}" class="space-y-5">
                @csrf

                <!-- Pilih Santri -->
                <div>
                    <label for="santri_id" class="block text-sm font-bold text-slate-700 mb-1.5">Nama Santri *</label>
                    <select name="santri_id" id="santri_id" required class="w-full py-2.5 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                        <option value="">-- Pilih Santri --</option>
                        @foreach ($students as $student)
                            <option value="{{ $student->id }}" {{ (old('santri_id', $selectedStudentId) == $student->id) ? 'selected' : '' }}>
                                {{ $student->nama }} (Kelas: {{ $student->kelas }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Judul Kasus -->
                <div>
                    <label for="judul_kasus" class="block text-sm font-bold text-slate-700 mb-1.5">Judul Kasus *</label>
                    <input type="text" name="judul_kasus" id="judul_kasus" value="{{ old('judul_kasus') }}" placeholder="Contoh: Terlambat shalat jamaah berulang & tidak disiplin" required class="w-full py-2 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                </div>

                <!-- Permasalahan / Detail -->
                <div>
                    <label for="permasalahan" class="block text-sm font-bold text-slate-700 mb-1.5">Uraian Masalah / Kronologi *</label>
                    <textarea name="permasalahan" id="permasalahan" rows="5" placeholder="Tuliskan latar belakang permasalahan, pola perilaku menyimpang yang teramati, atau pelanggaran yang memicu pembukaan kasus..." required class="w-full py-2 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">{{ old('permasalahan') }}</textarea>
                </div>

                <!-- Form Submit Actions -->
                <div class="pt-6 border-t border-slate-100 flex items-center justify-end space-x-3">
                    <a href="{{ route('pembinaan.index') }}" class="px-5 py-2.5 border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold rounded-xl text-sm transition">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl text-sm transition shadow-sm">
                        Buka Kasus
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
