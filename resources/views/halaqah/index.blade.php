<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-slate-900 leading-tight">
            {{ __('Jurnal Halaqah & Tahfidz') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        <!-- Date and Type Selection Form -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
            <form method="GET" action="{{ route('halaqah.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <!-- Date -->
                <div>
                    <label for="date" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Tanggal Halaqah</label>
                    <input type="date" name="date" id="date" value="{{ $date }}" class="w-full py-2 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                </div>

                <!-- Jenis Halaqah -->
                <div>
                    <label for="jenis" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Waktu Halaqah</label>
                    <select name="jenis" id="jenis" class="w-full py-2 px-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                        <option value="Pagi" {{ $jenis === 'Pagi' ? 'selected' : '' }}>Halaqah Pagi</option>
                        <option value="Sore" {{ $jenis === 'Sore' ? 'selected' : '' }}>Halaqah Sore</option>
                    </select>
                </div>

                <!-- Action Button -->
                <div class="flex items-end">
                    <button type="submit" class="w-full py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-xl transition duration-150">
                        Pilih Lembar Halaqah
                    </button>
                </div>
            </form>
        </div>

        <!-- Student Memorization Input Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden" x-data="{ searchQuery: '' }">
            
            <!-- Quick search filter -->
            <div class="p-4 border-b border-slate-100 bg-slate-50/50">
                <div class="relative max-w-md">
                    <input type="text" x-model="searchQuery" placeholder="Cari nama santri..." class="w-full pl-9 pr-4 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                </div>
            </div>

            <!-- Entries List -->
            <div class="divide-y divide-slate-100">
                @php $studentCount = 0; @endphp
                @foreach ($students as $student)
                    @php 
                        $studentCount++;
                        $entry = $entries[$student->id] ?? null;
                    @endphp
                    <!-- Student Row Component -->
                    <div 
                        x-data="{
                            ziyadah: '{{ $entry ? $entry->ziyadah_pages : '' }}',
                            murajaah: '{{ $entry ? $entry->murajaah_pages : '' }}',
                            catatan: '{{ $entry ? $entry->catatan : '' }}',
                            loading: false,
                            success: false,
                            async save() {
                                if (this.loading) return;
                                this.loading = true;
                                this.success = false;
                                try {
                                    let response = await fetch('{{ route('halaqah.store') }}', {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                            'Accept': 'application/json'
                                        },
                                        body: JSON.stringify({
                                            santri_id: '{{ $student->id }}',
                                            jenis: '{{ $jenis }}',
                                            tanggal: '{{ $date }}',
                                            ziyadah_pages: this.ziyadah || 0,
                                            murajaah_pages: this.murajaah || 0,
                                            catatan: this.catatan
                                        })
                                    });
                                    let data = await response.json();
                                    if (data.success) {
                                        this.success = true;
                                        setTimeout(() => this.success = false, 2000);
                                    } else {
                                        alert('Gagal menyimpan setoran.');
                                    }
                                } catch (e) {
                                    alert('Terjadi kesalahan jaringan.');
                                } finally {
                                    this.loading = false;
                                }
                            }
                        }"
                        x-show="searchQuery === '' || '{{ strtolower($student->nama) }}'.includes(searchQuery.toLowerCase()) || '{{ strtolower($student->nama_panggilan) }}'.includes(searchQuery.toLowerCase())"
                        class="p-5 flex flex-col md:flex-row md:items-center justify-between gap-4"
                    >
                        <!-- Student details -->
                        <div class="flex items-center space-x-3 min-w-0 md:w-1/4">
                            <div class="h-9 w-9 bg-slate-100 text-slate-700 font-bold rounded-full flex items-center justify-center text-xs shrink-0">
                                {{ substr($student->nama, 0, 2) }}
                            </div>
                            <div class="truncate">
                                <a href="{{ route('santri.show', $student->id) }}" class="text-sm font-bold text-slate-900 hover:text-emerald-700 block truncate transition">
                                    {{ $student->nama }}
                                </a>
                                <span class="text-[10px] text-slate-400 font-semibold block uppercase">Target: Ziy {{ $student->target_ziyadah_harian }} hal • Mur {{ $student->target_murajaah_harian }} hal</span>
                            </div>
                        </div>

                        <!-- Numeric Inputs and Notes Form Grid -->
                        <div class="flex-1 grid grid-cols-2 md:grid-cols-3 gap-3 items-center">
                            <!-- Ziyadah Input -->
                            <div class="flex items-center space-x-2 bg-slate-50 border border-slate-200 rounded-xl px-3 py-1.5 focus-within:border-emerald-500 focus-within:ring-1 focus-within:ring-emerald-500">
                                <span class="text-[10px] font-bold text-slate-400 uppercase">Ziyadah</span>
                                <input type="number" step="0.1" min="0" x-model="ziyadah" placeholder="0" class="w-full text-right bg-transparent border-none p-0 text-sm font-bold focus:ring-0 focus:outline-none">
                                <span class="text-[10px] text-slate-400">hal</span>
                            </div>

                            <!-- Murajaah Input -->
                            <div class="flex items-center space-x-2 bg-slate-50 border border-slate-200 rounded-xl px-3 py-1.5 focus-within:border-emerald-500 focus-within:ring-1 focus-within:ring-emerald-500">
                                <span class="text-[10px] font-bold text-slate-400 uppercase">Murajaah</span>
                                <input type="number" step="0.1" min="0" x-model="murajaah" placeholder="0" class="w-full text-right bg-transparent border-none p-0 text-sm font-bold focus:ring-0 focus:outline-none">
                                <span class="text-[10px] text-slate-400">hal</span>
                            </div>

                            <!-- Notes Input -->
                            <div class="col-span-2 md:col-span-1">
                                <input type="text" x-model="catatan" placeholder="Catatan hafalan..." class="w-full py-2 px-3 border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-emerald-500">
                            </div>
                        </div>

                        <!-- Save Icon Actions -->
                        <div class="flex items-center justify-end shrink-0 md:w-20">
                            <button 
                                type="button" 
                                @click="save()"
                                :class="success ? 'bg-emerald-600 text-white border-emerald-700' : 'bg-slate-900 hover:bg-slate-800 text-white'"
                                class="h-9 w-9 rounded-xl flex items-center justify-center transition duration-150 active:scale-95 border relative shadow-sm"
                            >
                                <div x-show="loading" class="absolute inset-0 bg-slate-900/50 rounded-xl flex items-center justify-center">
                                    <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                </div>
                                <span x-show="!loading && !success">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2v-3M9 11V3m0 0L6 6m3-3l3 3"/></svg>
                                </span>
                                <span x-show="!loading && success" x-cloak>
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                            </button>
                        </div>
                    </div>
                @endforeach

                @if ($studentCount === 0)
                    <div class="p-12 text-center text-slate-400">
                        Tidak ada santri aktif dalam sistem.
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
