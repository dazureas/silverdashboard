<x-admin-layout title="Tambah Varian Baru">
    <div class="max-w-3xl">
        <!-- Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold tracking-tight text-slate-900 leading-none">Register Variant</h2>
                <p class="text-sm text-slate-500 mt-2">Define new weight metrics and SKUs for your product collection.</p>
            </div>
            <div class="w-12 h-12 bg-indigo-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-indigo-100">
                <i data-lucide="plus" class="w-6 h-6"></i>
            </div>
        </div>

        <form action="{{ route('product-variants.store') }}" method="POST">
            @csrf
            
            @include('admin.variants._form', ['isEdit' => false])
        </form>
    </div>
</x-admin-layout>
