<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Digital Certificate of Authenticity - PMGS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .lux-shadow { shadow-xl shadow-slate-200/50; }
        .gold-shimmer {
            background: linear-gradient(135deg, #c5a059 0%, #ecd08c 50%, #c5a059 100%);
        }
    </style>
</head>
<body class="min-h-full flex items-center justify-center p-4 md:p-8">
    <div class="max-w-xl w-full">
        <!-- Main Certificate Container -->
        <div class="bg-white rounded-[3rem] shadow-2xl overflow-hidden border border-slate-200 relative animate-in fade-in zoom-in-95 duration-700">
            <!-- Top Elegant Bar -->
            <div class="h-3 gold-shimmer"></div>
            
            <!-- Branding Header -->
            <div class="p-10 pb-6 text-center">
                <div class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-600 px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest mb-8 border border-emerald-100 shadow-sm animate-bounce">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Authentic Verified
                </div>
                <h1 class="text-xs font-black text-slate-400 uppercase tracking-[0.3em] mb-2 leading-none">PUTRA MULYADI</h1>
                <p class="text-xl font-black text-slate-900 uppercase tracking-[0.1em]">GOLD & SILVER</p>
                <div class="w-12 h-0.5 bg-slate-100 mx-auto mt-6"></div>
            </div>

            <!-- Certificate Body -->
            <div class="px-10 py-6 space-y-8">
                <div class="text-center space-y-2">
                    <h2 class="text-[10px] font-black text-indigo-600 uppercase tracking-[0.2em]">Digital Authentication System</h2>
                    <p class="text-xs font-bold text-slate-500 leading-relaxed uppercase">Sertifikat ini menjamin keaslian produk perak <br class="hidden sm:block"/> yang diproduksi oleh unit produksi resmi kami.</p>
                </div>

                <!-- Product Display Card -->
                <div class="bg-slate-50 rounded-[2.5rem] p-6 border border-slate-100 flex items-center gap-6 group">
                    <div class="shrink-0">
                        @if($serialItem->variant->product->photo_path)
                            <img src="{{ asset('storage/' . $serialItem->variant->product->photo_path) }}" class="w-24 h-24 rounded-3xl object-cover border-4 border-white shadow-xl rotate-[-2deg] group-hover:rotate-0 transition-transform duration-500">
                        @else
                            <div class="w-24 h-24 bg-white rounded-3xl border-4 border-white shadow-xl flex items-center justify-center text-slate-300 rotate-[-2deg] group-hover:rotate-0 transition-transform duration-500">
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                            </div>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Authenticated Product</p>
                        <h3 class="text-xl font-black text-slate-900 tracking-tight truncate">{{ $serialItem->variant->product->name }}</h3>
                        <div class="flex flex-wrap gap-2 mt-2">
                            <span class="px-2 py-0.5 bg-white border border-slate-200 text-[10px] font-black text-slate-600 rounded-lg uppercase whitespace-nowrap">{{ $serialItem->variant->product->category }}</span>
                        </div>
                    </div>
                </div>

                <!-- Tech DNA Grid -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-white p-5 rounded-3xl border border-slate-100 shadow-sm">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Purity Grade</p>
                        <p class="text-lg font-black text-slate-900">{{ $serialItem->variant->product->silver_type }}</p>
                    </div>
                    <div class="bg-white p-5 rounded-3xl border border-slate-100 shadow-sm">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Net Weight</p>
                        <p class="text-lg font-black text-slate-900">{{ (float)$serialItem->variant->weight_gram }} gr</p>
                    </div>
                </div>

                <!-- Security Details -->
                <div class="space-y-4 pt-6 border-t border-slate-50">
                    <div class="flex justify-between items-center text-xs">
                        <span class="font-black text-slate-400 uppercase tracking-widest">Serial Number Identity</span>
                        <span class="font-mono font-black text-indigo-600 bg-indigo-50 px-3 py-1 rounded-lg border border-indigo-100/50">{{ $serialItem->serial_number }}</span>
                    </div>
                    <div class="flex justify-between items-center text-xs">
                        <span class="font-black text-slate-400 uppercase tracking-widest">Registry Timestamp</span>
                        <span class="font-bold text-slate-900">{{ $serialItem->created_at->format('M d, Y - H:i') }}</span>
                    </div>
                    <div class="flex justify-between items-center text-xs">
                        <span class="font-black text-slate-400 uppercase tracking-widest">Verification Cycles</span>
                        <span class="font-bold text-slate-900 bg-slate-100 px-2 py-0.5 rounded-md border border-slate-200">{{ $serialItem->scans_count }} times</span>
                    </div>
                </div>
            </div>

            <!-- Footer Message -->
            <div class="bg-slate-900 p-8 text-center relative overflow-hidden group">
                <div class="absolute inset-0 bg-indigo-600 translate-y-full group-hover:translate-y-0 transition-transform duration-500"></div>
                <div class="relative z-10 space-y-1">
                    <p class="text-white text-[10px] font-black tracking-[0.4em] uppercase">Trust in the Masterwork</p>
                    <p class="text-indigo-400 text-[10px] font-bold uppercase tracking-widest group-hover:text-white transition-colors">Official Authenticity Report • PMC SYSTEM</p>
                </div>
            </div>
        </div>

        <!-- System Footer -->
        <p class="mt-8 text-center text-slate-400 text-[10px] font-black uppercase tracking-[0.3em]">
            &copy; {{ date('Y') }} PUTRA MULYADI GOLD & SILVER. ALL RIGHTS RESERVED.
        </p>
    </div>
</body>
</html>
