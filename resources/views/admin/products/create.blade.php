<x-admin-layout title="Tambah Produk">
    <div class="space-y-8">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center gap-2 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">
                    <a href="{{ route('products.index') }}" class="hover:text-indigo-600 transition-colors">Catalog</a>
                    <i data-lucide="chevron-right" class="w-3 h-3"></i>
                    <span class="text-slate-900">Creation Mode</span>
                </div>
                <h2 class="text-3xl font-black text-slate-900 tracking-tight">Register New Product</h2>
            </div>
        </div>

        <!-- Form -->
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.products._form', ['isEdit' => false])
        </form>
    </div>
</x-admin-layout>
