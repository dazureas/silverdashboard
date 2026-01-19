<x-admin-layout title="Tambah Serial Manual">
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
        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-200 shadow-xl shadow-slate-200/50 flex justify-between items-center bg-gradient-to-br from-white to-indigo-50/20">
            <div>
                <a href="{{ route('serial-items.index') }}" class="inline-flex items-center gap-2 text-[10px] font-black uppercase text-slate-400 hover:text-indigo-600 transition-colors mb-4 group">
                    <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-1 transition-transform"></i>
                    Kembali ke Daftar
                </a>
                <h2 class="text-3xl font-black text-slate-900 tracking-tight">Input Serial Manual</h2>
                <p class="text-indigo-600 font-bold uppercase tracking-widest text-[10px] mt-1">Manual entry for special or custom items</p>
            </div>
            <div class="p-4 bg-white/50 rounded-2xl border border-slate-100">
                <i data-lucide="edit-3" class="w-8 h-8 text-indigo-200"></i>
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-xl shadow-slate-200/50 p-10 overflow-hidden relative">
            <div class="absolute top-0 right-0 w-64 h-64 bg-indigo-50 rounded-full blur-[100px] -mr-32 -mt-32 opacity-50"></div>
            
            <form action="{{ route('serial-items.store') }}" method="POST" class="relative z-10 space-y-8">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-6">
                        <div class="space-y-3">
                            <label class="text-xs font-black uppercase text-slate-400 tracking-widest pl-1">1. Pilih Produk</label>
                            <select x-model="productId" @change="fetchVariants()" class="w-full rounded-2xl border-slate-200 bg-slate-50 p-4 text-sm font-bold focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 transition-all cursor-pointer">
                                <option value="">-- Pilih Produk --</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-3">
                            <label class="text-xs font-black uppercase text-slate-400 tracking-widest pl-1">2. Pilih Varian</label>
                            <div class="relative">
                                <select name="product_variant_id" required :disabled="!productId || loading" class="w-full rounded-2xl border-slate-200 bg-slate-50 p-4 text-sm font-bold focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 transition-all cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                                    <option value="">-- Pilih Varian --</option>
                                    <template x-for="variant in variants" :key="variant.id">
                                        <option :value="variant.id" x-text="`${variant.weight_gram}gr - ${variant.silver_type || 'Silver'}`"></option>
                                    </template>
                                </select>
                                <div x-show="productId && variants.length === 0 && !loading" class="mt-2 p-4 bg-rose-50 rounded-xl border border-rose-100 flex flex-col gap-3">
                                    <p class="text-[10px] text-rose-600 font-bold uppercase tracking-widest">⚠️ Produk ini belum memiliki varian.</p>
                                    <a :href="`/admin/product-variants/create?product_id=${productId}`" class="inline-flex items-center gap-2 text-[10px] font-black text-indigo-600 uppercase hover:underline">
                                        Tambah Varian ke Produk Ini <i data-lucide="arrow-right" class="w-3 h-3"></i>
                                    </a>
                                </div>
                            </div>
                            @error('product_variant_id') <p class="text-[10px] font-black text-rose-500 uppercase">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="space-y-3">
                            <label class="text-xs font-black uppercase text-slate-400 tracking-widest pl-1">3. Nomor Serial (Opsional)</label>
                            <input type="text" name="serial_number" placeholder="Kosongkan untuk auto-generate" class="w-full rounded-2xl border-slate-200 bg-slate-50 p-4 text-sm font-bold focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 transition-all uppercase placeholder:normal-case">
                            <p class="text-[10px] text-slate-400 font-bold leading-relaxed px-1">Jika dikosongkan, sistem akan membuat format PMGS-ID secara otomatis.</p>
                            @error('serial_number') <p class="text-[10px] font-black text-rose-500 uppercase font-mono">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="pt-6 border-t border-slate-50 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3 text-[10px] font-black uppercase text-slate-400">
                        <i data-lucide="shield-check" class="w-4 h-4 text-emerald-500"></i>
                        QR Code & Unique Token akan digenerate otomatis
                    </div>
                    <button type="submit" class="bg-indigo-600 text-white px-10 py-4 rounded-2xl font-black text-sm hover:bg-slate-900 transition-all shadow-xl shadow-indigo-100 active:scale-95 disabled:opacity-50" :disabled="!productId || variants.length === 0">
                        Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
