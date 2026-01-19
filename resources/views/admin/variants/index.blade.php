<x-admin-layout title="Varian Produk">
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <h2 class="text-2xl font-semibold tracking-tight text-slate-900">Weight Variants</h2>
                <p class="text-sm text-slate-500 mt-1">Manage specific weights and SKU definitions for your master catalog.</p>
            </div>
            <a href="{{ route('product-variants.create') }}" class="btn-primary">
                <i data-lucide="layers-2" class="w-4 h-4 mr-2 text-indigo-200"></i>
                Tambah Varian
            </a>
        </div>

        <!-- Table Card -->
        <div class="card overflow-hidden">
            <div class="table-wrap">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th class="th">Master Product</th>
                            <th class="th">Weight Unit</th>
                            <th class="th">SKU Reference</th>
                            <th class="th text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($variants as $variant)
                        <tr class="tr-hover odd:bg-white even:bg-slate-50/20 group">
                            <td class="td whitespace-nowrap">
                                <p class="text-sm font-bold text-slate-900 leading-none">{{ $variant->product->name }}</p>
                                <p class="text-[10px] text-slate-500 font-medium uppercase tracking-widest mt-1.5">{{ $variant->product->category }} • {{ $variant->product->silver_type }}</p>
                            </td>
                            <td class="td whitespace-nowrap">
                                <span class="badge-success px-3 py-1 text-xs">
                                    {{ $variant->weight_gram }} gr
                                </span>
                            </td>
                            <td class="td whitespace-nowrap">
                                <span class="font-mono text-xs font-bold text-slate-600 bg-slate-100 px-2 py-1 rounded">{{ $variant->sku ?? 'N/A' }}</span>
                            </td>
                            <td class="td text-right">
                                <div class="inline-flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('product-variants.edit', $variant) }}" class="btn-icon">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </a>
                                    <form action="{{ route('product-variants.destroy', $variant) }}" method="POST" onsubmit="return confirm('Hapus varian ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-icon text-slate-400 hover:text-rose-600 hover:bg-rose-50">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="td text-center py-20 grayscale opacity-40">
                                <i data-lucide="layers" class="w-12 h-12 mx-auto mb-4"></i>
                                <p class="text-sm font-bold uppercase tracking-widest">No variants defined</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($variants->hasPages())
                <div class="px-6 py-4 bg-slate-50/50 border-t border-slate-100">
                    {{ $variants->links() }}
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
