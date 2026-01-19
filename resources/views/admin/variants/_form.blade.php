@php
    $isEdit = $isEdit ?? false;
@endphp

<div class="card p-8 lg:p-10 space-y-8">
    <div class="grid grid-cols-1 gap-6">
        <!-- Master Product Selection -->
        <div class="space-y-2">
            <label for="product_id" class="text-xs font-bold text-slate-500 uppercase tracking-widest ml-1">Master Product Catalog</label>
            <div class="relative group">
                <div class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 group-focus-within:text-indigo-500 transition-colors z-10">
                    <i data-lucide="package" class="w-4 h-4"></i>
                </div>
                <select id="product_id" name="product_id" class="select pl-11 font-bold bg-slate-50 border-none focus:bg-white transition-all shadow-sm" required>
                    <option value="">-- Select Master Product --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" {{ old('product_id', $productVariant->product_id ?? request('product_id')) == $product->id ? 'selected' : '' }}>
                            {{ $product->name }} ({{ $product->category }} • {{ $product->silver_type }})
                        </option>
                    @endforeach
                </select>
            </div>
            @error('product_id') <p class="text-[10px] font-bold text-rose-600 uppercase tracking-widest mt-1 ml-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Weight -->
            <div class="space-y-2">
                <label for="weight_gram" class="text-xs font-bold text-slate-500 uppercase tracking-widest ml-1">Mass / Weight (Gram)</label>
                <div class="relative group">
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 group-focus-within:text-indigo-500 transition-colors">
                        <i data-lucide="scale" class="w-4 h-4"></i>
                    </div>
                    <input id="weight_gram" name="weight_gram" type="number" step="0.01" value="{{ old('weight_gram', $productVariant->weight_gram ?? '') }}" 
                           class="input pl-11 font-bold bg-slate-50 border-none focus:bg-white transition-all shadow-sm" required placeholder="e.g., 10.00">
                </div>
                @error('weight_gram') <p class="text-[10px] font-bold text-rose-600 uppercase tracking-widest mt-1 ml-1">{{ $message }}</p> @enderror
            </div>

            <!-- SKU -->
            <div class="space-y-2">
                <label for="sku" class="text-xs font-bold text-slate-500 uppercase tracking-widest ml-1">SKU / Internal Suffix</label>
                <div class="relative group">
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 group-focus-within:text-indigo-500 transition-colors">
                        <i data-lucide="barcode" class="w-4 h-4"></i>
                    </div>
                    <input id="sku" name="sku" type="text" value="{{ old('sku', $productVariant->sku ?? '') }}" 
                           class="input pl-11 font-mono font-bold bg-slate-50 border-none focus:bg-white transition-all shadow-sm" placeholder="e.g., SLV-925-10G">
                </div>
                @error('sku') <p class="text-[10px] font-bold text-rose-600 uppercase tracking-widest mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>
</div>

<div class="flex items-center justify-between mt-8 p-6 bg-white rounded-2xl border border-slate-200 shadow-sm border-t-4 border-t-indigo-500">
    <a href="{{ route('product-variants.index') }}" class="btn-outline px-8 border-none hover:bg-slate-50 text-slate-400 hover:text-slate-600 font-bold uppercase tracking-widest text-[10px]">
        Cancel & Return
    </a>
    <button type="submit" class="btn-primary px-10 py-3.5 text-[10px] uppercase tracking-[0.2em] font-bold transition-all shadow-xl shadow-indigo-100">
        {{ $isEdit ? 'Authorize Changes' : 'Register Variant' }}
    </button>
</div>
