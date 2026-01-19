<x-admin-layout title="Daftar Produk">
    <div class="space-y-6">
        <!-- Post-Creation Banner -->
        @if(session('show_post_creation_banner'))
        <div class="card bg-indigo-600 p-8 text-white border-none shadow-xl shadow-indigo-100 relative overflow-hidden animate-in slide-in-from-top duration-500">
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
            <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-6">
                <div>
                    <h3 class="text-xl font-bold tracking-tight mb-1">Produk Tersimpan! 💎</h3>
                    <p class="text-indigo-100 text-sm font-medium">Langkah selanjutnya: Tambahkan Varian per berat untuk membuat Serial & QR.</p>
                </div>
                <div class="flex gap-4">
                    <a href="{{ route('product-variants.create', ['product_id' => session('created_product')->id]) }}" class="btn bg-white text-indigo-600 hover:bg-slate-50 shadow-lg">
                        Tambah Varian Sekarang
                    </a>
                    <button @click="$el.closest('.card').remove()" class="text-white/70 hover:text-white text-xs font-bold uppercase tracking-widest">
                        Nanti Saja
                    </button>
                </div>
            </div>
        </div>
        @endif

        <!-- Header Section -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <h2 class="text-2xl font-semibold tracking-tight text-slate-900">Product Master Data</h2>
                <p class="text-sm text-slate-500 mt-1">Management of core catalog items and product specifications.</p>
            </div>
            <a href="{{ route('products.create') }}" class="btn-primary">
                <i data-lucide="package-plus" class="w-4 h-4 mr-2"></i>
                Tambah Produk
            </a>
        </div>

        <!-- Table Card -->
        <div class="card overflow-hidden">
            <div class="table-wrap">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th class="th">Visual</th>
                            <th class="th">Product Detail</th>
                            <th class="th">Category</th>
                            <th class="th">Silver Type</th>
                            <th class="th text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($products as $product)
                        <tr class="tr-hover tr-zebra group">
                            <td class="td whitespace-nowrap">
                                @if($product->photo_path)
                                    <img src="{{ asset('storage/' . $product->photo_path) }}" alt="{{ $product->name }}" class="w-12 h-12 rounded-xl object-cover border border-slate-200 shadow-sm group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-12 h-12 bg-slate-50 rounded-xl flex items-center justify-center text-slate-300 border border-slate-200 group-hover:bg-white transition-colors">
                                        <i data-lucide="image" class="w-5 h-5"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="td">
                                <p class="text-sm font-bold text-slate-900 leading-none">{{ $product->name }}</p>
                                <p class="text-[10px] text-slate-500 font-medium uppercase mt-1 line-clamp-1 max-w-[300px]">{{ $product->description }}</p>
                            </td>
                            <td class="td">
                                <span class="badge-indigo">{{ $product->category }}</span>
                            </td>
                            <td class="td">
                                <div class="flex items-center gap-2">
                                    <div class="w-1.5 h-1.5 rounded-full bg-indigo-400"></div>
                                    <span class="text-sm font-semibold text-slate-600">{{ $product->silver_type }}</span>
                                </div>
                            </td>
                            <td class="td text-right">
                                <div class="inline-flex gap-1">
                                    <a href="{{ route('products.edit', $product) }}" class="p-2 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-all" title="Edit">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-all" title="Delete">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="td text-center py-20 grayscale opacity-40">
                                <i data-lucide="package-search" class="w-12 h-12 mx-auto mb-4"></i>
                                <p class="text-sm font-bold uppercase tracking-widest">Master data is empty</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($products->hasPages())
                <div class="px-6 py-4 bg-slate-50/50 border-t border-slate-100">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
