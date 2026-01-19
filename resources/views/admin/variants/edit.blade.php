<x-admin-layout title="Edit Varian">
    <div class="max-w-3xl">
        <!-- Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold tracking-tight text-slate-900 leading-none">Modify Variant</h2>
                <p class="text-sm text-slate-500 mt-2">Adjust unit metrics or SKU definitions for existing master data.</p>
            </div>
            <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 border border-indigo-100 shadow-sm animate-pulse">
                <i data-lucide="edit-3" class="w-6 h-6"></i>
            </div>
        </div>

        <form action="{{ route('product-variants.update', $productVariant->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            @include('admin.variants._form', ['isEdit' => true])
        </form>
    </div>
</x-admin-layout>
