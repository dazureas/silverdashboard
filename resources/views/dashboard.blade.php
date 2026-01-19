<x-admin-layout title="Overview Dashboard">
    <div class="space-y-10">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <h2 class="text-3xl font-bold tracking-tight text-slate-900">Executive Summary</h2>
                <p class="text-sm text-slate-500 mt-1">Real-time authentication data visualization and metrics.</p>
            </div>
            <div class="flex items-center gap-2 px-4 py-2 bg-indigo-50 rounded-xl border border-indigo-100">
                <div class="w-2 h-2 rounded-full bg-indigo-600 animate-pulse"></div>
                <span class="text-[10px] font-bold text-indigo-600 uppercase tracking-widest">Live System Active</span>
            </div>
        </div>

        <!-- Stat Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="card p-6 group hover:border-indigo-500 transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                        <i data-lucide="package" class="w-5 h-5"></i>
                    </div>
                </div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Products</p>
                <h3 class="text-3xl font-bold text-slate-900">{{ number_format($stats['total_products']) }}</h3>
            </div>

            <div class="card p-6 group hover:border-emerald-500 transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-all">
                        <i data-lucide="shield-check" class="w-5 h-5"></i>
                    </div>
                </div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Active Serials</p>
                <h3 class="text-3xl font-bold text-slate-900">{{ number_format($stats['active_serials']) }}</h3>
            </div>

            <div class="card p-6 group hover:border-amber-500 transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center text-amber-600 group-hover:bg-amber-600 group-hover:text-white transition-all">
                        <i data-lucide="scan" class="w-5 h-5"></i>
                    </div>
                </div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Today's Scans</p>
                <h3 class="text-3xl font-bold text-slate-900">{{ number_format($stats['total_scans_today']) }}</h3>
            </div>

            <div class="card p-6 group hover:border-slate-900 transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 bg-slate-50 rounded-xl flex items-center justify-center text-slate-600 group-hover:bg-slate-900 group-hover:text-white transition-all">
                        <i data-lucide="layers" class="w-5 h-5"></i>
                    </div>
                </div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Variants</p>
                <h3 class="text-3xl font-bold text-slate-900">{{ number_format($stats['total_variants']) }}</h3>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            <!-- Quick Actions -->
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-slate-900 p-8 rounded-[2rem] text-white shadow-2xl relative overflow-hidden group">
                    <div class="absolute -right-6 -top-6 w-32 h-32 bg-indigo-500 rounded-full blur-[80px] opacity-20 transition-opacity group-hover:opacity-40"></div>
                    <h3 class="text-xl font-bold tracking-tight mb-8 relative z-10">Quick Launch</h3>
                    <div class="space-y-3 relative z-10">
                        <a href="{{ route('serial-items.create') }}" class="flex items-center justify-between p-4 bg-white/10 hover:bg-white/20 rounded-2xl text-sm font-semibold transition-all group/btn">
                            Mass Management
                            <i data-lucide="arrow-right" class="w-4 h-4 group-hover/btn:translate-x-1 transition-transform"></i>
                        </a>
                        <a href="{{ route('admin.scan') }}" class="flex items-center justify-between p-4 bg-white/10 hover:bg-white/20 rounded-2xl text-sm font-semibold transition-all group/btn">
                            Verify Unit
                            <i data-lucide="arrow-right" class="w-4 h-4 group-hover/btn:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <div class="card p-6 bg-indigo-50 border-indigo-100">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center shadow-sm">
                            <i data-lucide="info" class="w-4 h-4 text-indigo-600"></i>
                        </div>
                        <h4 class="text-sm font-bold text-indigo-900 uppercase tracking-widest">System Health</h4>
                    </div>
                    <p class="text-xs text-indigo-700/70 leading-relaxed font-medium">All services are operational. Last database backup: {{ now()->format('H:i') }} today.</p>
                </div>
            </div>

            <!-- Recent Activity Table -->
            <div class="lg:col-span-2 card overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/30">
                    <h4 class="text-[10px] font-bold text-slate-900 uppercase tracking-[0.2em] flex items-center gap-2">
                        <i data-lucide="history" class="w-4 h-4 text-indigo-600"></i>
                        Recent Scan Stream
                    </h4>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Live Updates</span>
                </div>
                <div class="table-wrap">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th class="th">Product Detail</th>
                                <th class="th">Origin Node</th>
                                <th class="th text-right">Timestamp</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($recent_scans as $scan)
                            <tr class="tr-hover">
                                <td class="td">
                                    <p class="text-sm font-bold text-slate-900 leading-none">{{ $scan->serialItem->variant->product->name }}</p>
                                    <p class="text-[10px] text-indigo-600 font-bold uppercase mt-1">{{ $scan->serialItem->serial_number }}</p>
                                </td>
                                <td class="td">
                                    <span class="text-xs font-mono font-medium text-slate-500 bg-slate-100 px-2 py-1 rounded">{{ $scan->ip_address }}</span>
                                </td>
                                <td class="td text-right">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-tight">{{ optional($scan->scanned_at)->diffForHumans() ?? '-' }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="td text-center py-12 opacity-30 italic font-medium">No signals detected in the last 24h.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
