<x-admin-layout title="Import Serial CSV">
    <div class="max-w-4xl mx-auto space-y-8">
        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-200 shadow-xl shadow-slate-200/50 flex justify-between items-center group overflow-hidden relative">
            <div class="absolute -left-10 -top-10 w-48 h-48 bg-emerald-50 rounded-full blur-[100px] opacity-50 group-hover:opacity-100 transition-opacity"></div>
            <div class="relative z-10">
                <a href="{{ route('serial-items.index') }}" class="inline-flex items-center gap-2 text-[10px] font-black uppercase text-slate-400 hover:text-emerald-600 transition-colors mb-4 group/back">
                    <i data-lucide="arrow-left" class="w-4 h-4 group-hover/back:-translate-x-1 transition-transform"></i>
                    Kembali ke Daftar
                </a>
                <h2 class="text-3xl font-black text-slate-900 tracking-tight">CSV Batch Processor</h2>
                <p class="text-emerald-600 font-bold uppercase tracking-widest text-[10px] mt-1">Upload and register existing inventory data</p>
            </div>
            <div class="p-4 bg-emerald-50 rounded-2xl border border-emerald-100 relative z-10">
                <i data-lucide="upload-cloud" class="w-8 h-8 text-emerald-400"></i>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            <div class="lg:col-span-2 bg-white rounded-[2.5rem] border border-slate-200 shadow-xl shadow-slate-200/50 p-10">
                <form action="{{ route('serial-items.import') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    <div class="space-y-6">
                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest pl-1">Pilih File CSV (.csv / .txt)</label>
                        <div class="relative border-2 border-dashed border-slate-200 hover:border-emerald-200 bg-slate-50/50 hover:bg-emerald-50/20 rounded-[2rem] p-12 transition-all group/upload text-center">
                            <input type="file" name="csv_file" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20">
                            <div class="space-y-4">
                                <div class="w-16 h-16 bg-white rounded-2xl border border-slate-100 shadow-sm mx-auto flex items-center justify-center group-hover/upload:scale-110 transition-transform">
                                    <i data-lucide="file-spreadsheet" class="w-8 h-8 text-emerald-400"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-black text-slate-900 tracking-tight">Drop file here or click to browse</p>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">Maximum file size: 2MB</p>
                                </div>
                            </div>
                        </div>
                        @error('csv_file') <p class="text-[10px] font-black text-rose-500 uppercase">{{ $message }}</p> @enderror
                    </div>

                    <div class="pt-6 border-t border-slate-50 flex items-center justify-between">
                        <div class="flex items-center gap-2 text-[10px] font-black uppercase text-slate-400">
                             <i data-lucide="check-circle" class="w-4 h-4 text-emerald-500"></i>
                             Format akan divalidasi sistem
                        </div>
                        <button type="submit" class="bg-emerald-600 text-white px-10 py-4 rounded-2xl font-black text-sm hover:bg-slate-900 transition-all shadow-xl shadow-emerald-100 active:scale-95 flex items-center gap-2">
                            UPLOAD & PROCESS
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-xl shadow-slate-200/50 p-8 space-y-6">
                <h4 class="text-xs font-black text-slate-900 uppercase tracking-widest border-b border-slate-50 pb-4">Panduan Format</h4>
                <div class="space-y-4">
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-tighter mb-2">Required Headers:</p>
                        <ul class="text-[11px] font-mono font-black text-slate-600 space-y-1">
                            <li class="flex items-center gap-2 text-indigo-600">
                                <i data-lucide="chevron-right" class="w-3 h-3"></i> 
                                product_variant_id
                            </li>
                            <li class="flex items-center gap-2">
                                <i data-lucide="chevron-right" class="w-3 h-3"></i> 
                                serial_number
                            </li>
                        </ul>
                    </div>
                    <p class="text-[10px] font-bold text-slate-400 leading-relaxed uppercase tracking-tight">
                        * Jika <span class="text-indigo-600 font-black">serial_number</span> dikosongkan, sistem akan otomatis melakukan generate format PMGS.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
