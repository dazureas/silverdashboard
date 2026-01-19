<x-admin-layout title="Serial & QR Hub">
    <div x-data="{ 
        qrModal: false, 
        currentQr: '', 
        currentSerial: '',
        productId: '{{ request('product_id') }}',
        variants: @json($variants),
        fetchVariants() {
            if (!this.productId) {
                this.variants = [];
                return;
            }
            fetch(`/admin/products/${this.productId}/variants`)
                .then(res => res.json())
                .then(data => {
                    this.variants = data;
                });
        }
    }" class="space-y-6">
        
        <!-- Page Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-2xl font-semibold tracking-tight text-slate-900">Serial & QR Registry</h2>
                <p class="text-sm text-slate-500 mt-1">Management of unit authentication tokens and visual identifiers.</p>
            </div>
            
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('serial-items.create') }}" class="btn-primary">
                    <i data-lucide="plus" class="w-4 h-4 mr-2"></i> Single Entry
                </a>
                <a href="{{ route('serial-items.bulk.form') }}" class="btn-secondary">
                    <i data-lucide="layers" class="w-4 h-4 mr-2"></i> Bulk Generate
                </a>
                <a href="{{ route('serial-items.import.form') }}" class="btn-outline">
                    <i data-lucide="file-up" class="w-4 h-4 mr-2 text-indigo-600"></i> Import CSV
                </a>
            </div>
        </div>

        <!-- Toolbar Card -->
        <div class="card p-4">
            <form action="{{ route('serial-items.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4">
                <div class="md:col-span-3 relative">
                    <i data-lucide="search" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Serial or Token..." class="input pl-10">
                </div>
                
                <div class="md:col-span-3">
                    <select name="product_id" x-model="productId" @change="fetchVariants()" class="select">
                        <option value="">All Products</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <select name="variant_id" :disabled="!productId" class="select disabled:bg-slate-50">
                        <option value="">All Weights</option>
                        <template x-for="variant in variants" :key="variant.id">
                            <option :value="variant.id" :selected="variant.id == '{{ request('variant_id') }}'" x-text="`${variant.weight_gram}gr`"></option>
                        </template>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <select name="status" class="select">
                        <option value="">Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Disabled</option>
                    </select>
                </div>

                <div class="md:col-span-2 flex gap-2">
                    <button type="submit" class="btn-outline flex-1">
                        <i data-lucide="filter" class="w-4 h-4"></i>
                    </button>
                    <a href="{{ route('serial-items.index') }}" class="btn-outline text-slate-400 hover:text-rose-600" title="Reset">
                        <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                    </a>
                </div>
            </form>
        </div>

        <!-- Content Table Card -->
        <div class="card overflow-hidden">
            <div class="table-wrap">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th class="th">Serial & Product</th>
                            <th class="th text-center">Status</th>
                            <th class="th text-center">QR Code</th>
                            <th class="th text-center">Scans</th>
                            <th class="th">Last Detected</th>
                            <th class="th text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($serialItems as $item)
                        <tr class="tr-hover tr-zebra group">
                            <td class="td">
                                <div class="flex flex-col">
                                    <span class="font-mono text-xs font-bold text-indigo-600 leading-none mb-1">{{ $item->serial_number }}</span>
                                    <span class="text-sm font-semibold text-slate-900 leading-none">{{ $item->variant->product->name }}</span>
                                    <span class="text-[10px] text-slate-500 mt-1 uppercase font-medium tracking-wider">{{ $item->variant->weight_gram }}gr Varian</span>
                                </div>
                            </td>
                            <td class="td text-center">
                                @if($item->status == 'active')
                                    <span class="badge-success">Active</span>
                                @else
                                    <span class="badge-danger">Inactive</span>
                                @endif
                            </td>
                            <td class="td text-center">
                                @if($item->qr_path)
                                    <button @click="qrModal = true; currentQr = '{{ asset('storage/' . $item->qr_path) }}'; currentSerial = '{{ $item->serial_number }}'" 
                                            class="badge-indigo hover:bg-indigo-600 hover:text-white transition-all cursor-pointer">
                                        <i data-lucide="qr-code" class="w-3 h-3 mr-1"></i> Ready
                                    </button>
                                @else
                                    <form action="{{ route('serial-items.regenerate-qr', $item->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="badge-danger hover:bg-rose-600 hover:text-white transition-all">
                                            <i data-lucide="refresh-cw" class="w-3 h-3 mr-1"></i> Missing
                                        </button>
                                    </form>
                                @endif
                            </td>
                            <td class="td text-center">
                                <span class="text-sm font-bold text-slate-700">{{ number_format($item->scans_count) }}</span>
                            </td>
                            <td class="td">
                                @if($item->last_scanned_at)
                                    <p class="text-xs font-semibold text-slate-700 leading-none">{{ $item->last_scanned_at->format('M d, Y') }}</p>
                                    <p class="text-[10px] text-slate-400 mt-1 uppercase">{{ $item->last_scanned_at->format('H:i') }}</p>
                                @else
                                    <span class="text-xs text-slate-300 italic">Never</span>
                                @endif
                            </td>
                            <td class="td text-right">
                                <div x-data="{ open: false }" class="relative inline-block text-left">
                                    <button @click="open = !open" @click.away="open = false" class="btn-icon">
                                        <i data-lucide="more-horizontal" class="w-5 h-5"></i>
                                    </button>
                                    
                                    <div x-show="open" x-cloak 
                                         x-transition:enter="transition ease-out duration-100"
                                         x-transition:enter-start="transform opacity-0 scale-95"
                                         x-transition:enter-end="transform opacity-100 scale-100"
                                         class="absolute right-0 mt-2 w-48 bg-white border border-slate-200 rounded-xl shadow-xl z-20 py-2 text-left">
                                        
                                        @if($item->qr_path)
                                            <button @click="qrModal = true; currentQr = '{{ asset('storage/' . $item->qr_path) }}'; currentSerial = '{{ $item->serial_number }}'; open = false" 
                                                    class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 w-full text-left">
                                                <i data-lucide="qr-code" class="w-4 h-4 text-indigo-500"></i> View QR
                                            </button>
                                            
                                            <a href="{{ route('serial-items.download-qr', $item->id) }}" class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 w-full">
                                                <i data-lucide="download" class="w-4 h-4 text-blue-500"></i> Download QR
                                            </a>
                                        @endif

                                        <button @click="navigator.clipboard.writeText('{{ url('/v/' . $item->verify_token) }}').then(() => alert('Copied!'))"
                                                class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 w-full text-left">
                                            <i data-lucide="copy" class="w-4 h-4 text-emerald-500"></i> Copy Link
                                        </button>

                                        <a href="{{ url('/v/' . $item->verify_token) }}" target="_blank" class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 w-full">
                                            <i data-lucide="external-link" class="w-4 h-4 text-amber-500"></i> Open Verify
                                        </a>

                                        <div class="h-px bg-slate-100 my-1"></div>

                                        <form action="{{ route('serial-items.regenerate-qr', $item->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 w-full text-left">
                                                <i data-lucide="refresh-cw" class="w-4 h-4 text-indigo-400"></i> Regenerate QR
                                            </button>
                                        </form>

                                        <form action="{{ route('serial-items.toggle', $item->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="flex items-center gap-2 px-4 py-2 text-sm font-medium {{ $item->status == 'active' ? 'text-rose-600' : 'text-emerald-600' }} hover:bg-slate-50 w-full text-left transition-colors">
                                                <i data-lucide="{{ $item->status == 'active' ? 'eye-off' : 'eye' }}" class="w-4 h-4"></i>
                                                {{ $item->status == 'active' ? 'Disable Item' : 'Activate Item' }}
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="td text-center py-20">
                                <div class="flex flex-col items-center justify-center opacity-40">
                                    <div class="w-16 h-16 bg-slate-100 rounded-3xl flex items-center justify-center mb-4">
                                        <i data-lucide="package-search" class="w-8 h-8 text-slate-400"></i>
                                    </div>
                                    <h4 class="text-sm font-bold text-slate-900 tracking-tight">VAULT EMPTY</h4>
                                    <p class="text-xs font-medium text-slate-500 mt-1">No registered serial items found.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 bg-slate-50/50 border-t border-slate-100">
                {{ $serialItems->appends(request()->query())->links() }}
            </div>
        </div>

        <!-- Modal View QR -->
        <div x-show="qrModal" 
             style="display: none;"
             class="modal-overlay"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             x-cloak>
            
            <div @click.away="qrModal = false" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 class="modal-card">
                
                <div class="bg-indigo-600 p-8 text-center relative overflow-hidden">
                    <div class="absolute -right-10 -top-10 w-32 h-32 bg-white/10 rounded-full blur-3xl"></div>
                    <button @click="qrModal = false" class="absolute right-6 top-6 text-white/60 hover:text-white transition-colors">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                    <p class="text-[10px] font-bold text-indigo-100 uppercase tracking-[0.3em] mb-2">Identity Verification</p>
                    <h3 class="text-xl font-bold text-white tracking-tight" x-text="currentSerial"></h3>
                </div>
                
                <div class="p-10 flex flex-col items-center justify-center">
                    <div class="p-4 bg-white border border-slate-100 rounded-3xl shadow-xl transition-transform hover:rotate-1 duration-500">
                        <img :src="currentQr" :alt="currentSerial" class="w-48 h-48 rounded-xl ring-1 ring-slate-100">
                    </div>
                </div>

                <div class="p-8 pt-0 flex gap-3">
                    <a :href="currentQr" download class="btn-outline flex-1">
                        Download
                    </a>
                    <button @click="qrModal = false" class="btn-primary flex-[2]">
                        Close View
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
