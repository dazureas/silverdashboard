<x-admin-layout title="Generate Bulk Serial">
    <div class="max-w-4xl mx-auto space-y-8" x-data="{ 
        productId: '', 
        variants: [], 
        loading: false,
        fetchVariants() {
            if (!this.productId) {
                this.variants = [];
                return;
            }
            this.loading = true;
            fetch(`/admin/products/${this.productId}/variants`)
                .then(res => res.json())
                .then(data => {
                    this.variants = data;
                    this.loading = false;
                });
        }
    }">
        <div class="bg-slate-900 p-8 rounded-[2.5rem] shadow-xl shadow-slate-200 border border-slate-800 flex justify-between items-center overflow-hidden relative group">
            <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-indigo-500 rounded-full blur-[100px] opacity-10 group-hover:opacity-20 transition-opacity"></div>
            <div class="relative z-10">
                <a href="{{ route('serial-items.index') }}" class="inline-flex items-center gap-2 text-[10px] font-black uppercase text-slate-500 hover:text-indigo-400 transition-colors mb-4 group/back">
                    <i data-lucide="arrow-left" class="w-4 h-4 group-hover/back:-translate-x-1 transition-transform"></i>
                    Kembali ke Daftar
                </a>
                <h2 class="text-3xl font-black text-white tracking-tight">Mass Generation Unit</h2>
                <p class="text-indigo-400 font-bold uppercase tracking-widest text-[10px] mt-1">Efficiently create multiple authenticated serial codes</p>
            </div>
            <div class="p-4 bg-white/5 rounded-2xl border border-white/5 relative z-10">
                <i data-lucide="layers" class="w-8 h-8 text-indigo-400"></i>
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-xl shadow-slate-200/50 p-10">
            <form action="{{ route('serial-items.bulk') }}" method="POST" class="space-y-8">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
                    <div class="md:col-span-5 space-y-3">
                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest pl-1">1. Pilih Produk</label>
                        <select x-model="productId" @change="fetchVariants()" class="w-full rounded-2xl border-slate-200 bg-slate-50 p-4 text-sm font-bold focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 transition-all cursor-pointer">
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-4 space-y-3">
                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest pl-1">2. Pilih Varian</label>
                        <select name="product_variant_id" required :disabled="!productId || loading" class="w-full rounded-2xl border-slate-200 bg-slate-50 p-4 text-sm font-bold focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 transition-all cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                            <option value="">-- Pilih Varian --</option>
                            <template x-for="variant in variants" :key="variant.id">
                                <option :value="variant.id" x-text="`${variant.weight_gram}gr - ${variant.silver_type || 'Silver'}`"></option>
                            </template>
                        </select>
                        <div x-show="productId && variants.length === 0 && !loading" class="mt-2 text-[10px] text-rose-500 font-bold uppercase tracking-widest">
                            ⚠️ Produk ini belum memiliki varian.
                        </div>
                        @error('product_variant_id') <p class="text-[10px] font-black text-rose-500 uppercase">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-3 space-y-3">
                        <label class="text-xs font-black uppercase text-slate-400 tracking-widest pl-1">3. Jumlah (Qty)</label>
                        <input type="number" name="quantity" value="10" min="1" max="200" required class="w-full rounded-2xl border-slate-200 bg-slate-50 p-4 text-sm font-bold focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 transition-all">
                        @error('quantity') <p class="text-[10px] font-black text-rose-500 uppercase font-mono">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="bg-indigo-50/50 border border-indigo-100 p-6 rounded-3xl flex gap-4">
                    <div class="shrink-0 p-3 bg-white rounded-xl border border-indigo-100 shadow-sm self-start">
                        <i data-lucide="alert-circle" class="w-5 h-5 text-indigo-500"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-black text-indigo-900 border-b border-indigo-100/50 pb-2 mb-2">Penting Diketahui</h4>
                        <ul class="text-[10px] font-bold text-indigo-700/70 space-y-2 uppercase tracking-wide leading-relaxed">
                            <li class="flex items-center gap-2"><div class="w-1 h-1 bg-indigo-400 rounded-full"></div> QR Code dan Token unik akan dibuat otomatis untuk SETIAP item.</li>
                            <li class="flex items-center gap-2"><div class="w-1 h-1 bg-indigo-400 rounded-full"></div> Format nomor seri akan mengikuti pola PMGS modern secara otomatis.</li>
                            <li class="flex items-center gap-2"><div class="w-1 h-1 bg-indigo-400 rounded-full"></div> Proses generate massal mungkin memakan waktu beberapa detik.</li>
                        </ul>
                    </div>
                </div>

                <div class="pt-6 border-t border-slate-50 flex items-center justify-end">
                    <button type="submit" class="bg-slate-900 text-white px-12 py-4 rounded-2xl font-black text-sm hover:bg-indigo-600 transition-all shadow-xl shadow-slate-200 active:scale-95 flex items-center gap-3 disabled:opacity-50" :disabled="!productId || variants.length === 0">
                        <i data-lucide="zap" class="w-4 h-4 text-indigo-300"></i>
                        PROSES GENERATE SEKARANG
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
