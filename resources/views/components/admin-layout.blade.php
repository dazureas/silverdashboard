@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-bg">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ? $title . ' - ' : '' }}PUTRA MULYADI GOLD & SILVER</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="h-full text-textc antialiased" x-data="{ sidebarCollapsed: false, mobileSidebarOpen: false }">
    
    <!-- MOBILE OVERLAY -->
    <div x-show="mobileSidebarOpen" 
         x-transition:enter="transition-opacity ease-linear duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="mobileSidebarOpen = false"
         class="fixed inset-0 bg-textc/40 backdrop-blur-sm z-40 lg:hidden" x-cloak></div>

    <!-- SIDEBAR -->
    <aside 
        :class="{
            'translate-x-0': mobileSidebarOpen, 
            '-translate-x-full': !mobileSidebarOpen,
            'lg:translate-x-0 lg:w-[260px]': !sidebarCollapsed,
            'lg:w-[80px]': sidebarCollapsed
        }" 
        class="fixed inset-y-0 left-0 z-50 flex flex-col bg-surface border-r border-borderc transition-all duration-200 ease-in-out transform shadow-xl lg:shadow-none"
    >
        <!-- Brand Header -->
        <div class="h-16 flex items-center px-6 border-b border-borderc shrink-0 bg-surface">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-primary rounded-xl flex items-center justify-center shrink-0 shadow-lg shadow-primary/10">
                    <i data-lucide="gem" class="w-5 h-5 text-white"></i>
                </div>
                <div x-show="!sidebarCollapsed" x-transition.opacity class="whitespace-nowrap overflow-hidden">
                    <h1 class="font-bold text-xs tracking-tight text-textc uppercase leading-none">PUTRA MULYADI</h1>
                    <p class="text-[9px] font-semibold text-primary uppercase tracking-widest mt-1">GOLD & SILVER</p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto p-4 space-y-8 scrollbar-hide">
            <div>
                <p x-show="!sidebarCollapsed" class="px-2 text-[10px] font-bold text-mutedc uppercase tracking-[0.2em] mb-4">Main Navigation</p>
                <div class="space-y-1">
                    <x-admin-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="layout-dashboard" label="Dashboard" />
                    <x-admin-nav-link :href="route('serial-items.index')" :active="request()->routeIs('serial-items.*')" icon="qr-code" label="Serial & QR Registry" />
                </div>
            </div>

            <div>
                <p x-show="!sidebarCollapsed" class="px-2 text-[10px] font-bold text-mutedc uppercase tracking-[0.2em] mb-4">Catalog Management</p>
                <div class="space-y-1">
                    <x-admin-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')" icon="package" label="Master Produk" />
                    <x-admin-nav-link :href="route('product-variants.index')" :active="request()->routeIs('product-variants.*')" icon="layers" label="Varian Berat" />
                </div>
            </div>

            <div class="pt-2">
                <p x-show="!sidebarCollapsed" class="px-2 text-[10px] font-bold text-mutedc uppercase tracking-[0.2em] mb-4">Lab & Tools</p>
                <div class="space-y-1">
                    <x-admin-nav-link :href="route('admin.scan')" :active="request()->routeIs('admin.scan')" icon="scan-line" label="Scan Tester" />
                </div>
            </div>
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-borderc">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-3 w-full p-2.5 text-sm font-semibold text-mutedc hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-all group">
                    <i data-lucide="log-out" class="w-5 h-5 shrink-0 group-hover:translate-x-0.5 transition-transform"></i>
                    <span x-show="!sidebarCollapsed" class="truncate">Keluar Sesi</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN WRAPPER -->
    <div 
        :class="{
            'lg:pl-[260px]': !sidebarCollapsed,
            'lg:pl-[80px]': sidebarCollapsed
        }" 
        class="flex flex-col min-h-screen transition-all duration-200 ease-in-out"
    >
        
        <!-- TOPBAR -->
        <header class="h-16 bg-bg/80 backdrop-blur-md border-b border-borderc sticky top-0 z-30 flex items-center px-4 lg:px-8 justify-between">
            <div class="flex items-center gap-4">
                <!-- Mobile Toggle -->
                <button @click="mobileSidebarOpen = true" class="p-2 text-mutedc hover:bg-borderc rounded-lg lg:hidden transition-colors">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <!-- Desktop Toggle -->
                <button @click="sidebarCollapsed = !sidebarCollapsed" class="p-2 text-mutedc hover:text-textc hover:bg-borderc rounded-lg hidden lg:block transition-all">
                    <i :data-lucide="sidebarCollapsed ? 'indent-increase' : 'indent-decrease'" class="w-5 h-5"></i>
                </button>

                <div class="hidden sm:flex items-center gap-2">
                    <span class="text-[10px] font-bold text-mutedc uppercase tracking-widest">{{ $title ?? 'Admin Panel' }}</span>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <div class="hidden sm:flex flex-col items-end">
                    <span class="text-sm font-bold text-textc leading-none">{{ Auth::user()->name }}</span>
                    <span class="text-[10px] font-semibold text-primary uppercase tracking-widest mt-1">Authorized Access</span>
                </div>
                <div class="w-10 h-10 bg-surface border border-borderc rounded-xl flex items-center justify-center text-mutedc shadow-sm">
                    <i data-lucide="user" class="w-5 h-5 text-primary"></i>
                </div>
            </div>
        </header>

        <!-- MAIN CONTENT -->
        <main class="flex-1 p-6 lg:p-10 w-full max-w-7xl mx-auto">
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="mb-8 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl flex items-center shadow-sm animate-in fade-in slide-in-from-top-4 duration-300">
                    <div class="w-8 h-8 bg-emerald-500 rounded-lg flex items-center justify-center mr-3 shrink-0" style="background-color: rgb(16, 185, 129);">
                        <i data-lucide="check" class="w-4 h-4 text-white"></i>
                    </div>
                    <p class="text-emerald-900 font-semibold text-sm">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-8 p-4 bg-rose-50 border border-rose-100 rounded-2xl flex items-center shadow-sm animate-in fade-in slide-in-from-top-4 duration-300">
                    <div class="w-8 h-8 bg-rose-500 rounded-lg flex items-center justify-center mr-3 shrink-0" style="background-color: rgb(244, 63, 94);">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-white"></i>
                    </div>
                    <p class="text-rose-900 font-semibold text-sm">{{ session('error') }}</p>
                </div>
            @endif

            <!-- Content Slot -->
            <div class="animate-in fade-in slide-in-from-bottom-2 duration-500">
                {{ $slot }}
            </div>
        </main>
    </div>

    @stack('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
             lucide.createIcons();
        });
        document.addEventListener('alpine:initialized', () => {
             lucide.createIcons();
        });
    </script>
</body>
</html>
