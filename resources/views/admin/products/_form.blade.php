@php
    $isEdit = $isEdit ?? false;
@endphp

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Left: Form Fields -->
    <div class="lg:col-span-2 space-y-6">
        <div class="card p-8 space-y-6">
            <div>
                <label for="name" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Nama Produk <span class="text-rose-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $product->name ?? '') }}" 
                    class="input font-semibold" 
                    placeholder="Contoh: Kalung Perak 925 Model A" required>
                @error('name') <p class="mt-2 text-xs text-rose-600 font-semibold">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="category" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Kategori</label>
                    <input type="text" name="category" id="category" value="{{ old('category', $product->category ?? '') }}" 
                        class="input font-semibold" 
                        placeholder="Misal: Perhiasan">
                    @error('category') <p class="mt-2 text-xs text-rose-600 font-semibold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="silver_type" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Kadar Perak</label>
                    <input type="text" name="silver_type" id="silver_type" value="{{ old('silver_type', $product->silver_type ?? '') }}" 
                        class="input font-semibold" 
                        placeholder="Misal: 925">
                    @error('silver_type') <p class="mt-2 text-xs text-rose-600 font-semibold">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Deskripsi Produk</label>
                <textarea name="description" id="description" rows="4" 
                    class="textarea font-medium" 
                    placeholder="Jelaskan detail produk secara singkat...">{{ old('description', $product->description ?? '') }}</textarea>
                @error('description') <p class="mt-2 text-xs text-rose-600 font-semibold">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex items-center justify-between p-4 bg-slate-900 rounded-2xl shadow-lg">
            <a href="{{ route('products.index') }}" class="px-6 text-xs font-bold text-slate-400 hover:text-white uppercase tracking-widest transition-colors">Batal</a>
            <button type="submit" class="btn-primary px-8 py-3.5">
                {{ $isEdit ? 'Simpan Perubahan' : 'Daftarkan Produk' }}
            </button>
        </div>
    </div>

    <!-- Right: Photo Upload -->
    <div class="space-y-6">
        <div class="card p-8 text-center">
            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-6">Visual Preview</label>
            
            <div x-data="{ photoName: null, photoPreview: null }" class="space-y-6">
                <!-- Preview Area -->
                <div class="relative group">
                    <div class="w-full aspect-square bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200 overflow-hidden flex items-center justify-center transition-all group-hover:border-indigo-400">
                        @if($isEdit && isset($product->photo_path))
                            <img src="{{ asset('storage/' . $product->photo_path) }}" 
                                 x-show="!photoPreview" 
                                 class="w-full h-full object-cover">
                        @else
                            <div x-show="!photoPreview" class="text-slate-300">
                                <i data-lucide="image" class="w-16 h-16 opacity-20"></i>
                            </div>
                        @endif
                        
                        <template x-if="photoPreview">
                            <img :src="photoPreview" class="w-full h-full object-cover">
                        </template>
                    </div>

                    <label for="photo" class="absolute inset-0 cursor-pointer">
                        <input type="file" name="photo" id="photo" class="hidden" accept="image/*"
                            @change="
                                photoName = $event.target.files[0].name;
                                const reader = new FileReader();
                                reader.onload = (e) => { photoPreview = e.target.result; };
                                reader.readAsDataURL($event.target.files[0]);
                            ">
                    </label>
                </div>

                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Click image to upload</p>
                    <p class="text-[10px] text-slate-300 uppercase">PNG, JPG up to 2MB</p>
                </div>

                @error('photo') <p class="mt-2 text-xs text-rose-600 font-semibold">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="card p-6 bg-indigo-50 border-indigo-100 flex gap-3">
            <i data-lucide="info" class="w-5 h-5 text-indigo-500 shrink-0"></i>
            <p class="text-xs text-indigo-700/80 font-medium leading-relaxed">
                Data yang diinput akan menjadi identitas resmi produk di katalog <strong>PUTRA MULYADI GOLD & SILVER</strong>.
            </p>
        </div>
    </div>
</div>
