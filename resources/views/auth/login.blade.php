<x-guest-layout>
    <div class="relative group animate-in fade-in zoom-in-95 duration-500">
        <!-- Top Accent Line -->
        <div class="absolute -top-px left-0 right-0 h-1 bg-gradient-to-r from-primary to-gold rounded-t-2xl z-10"></div>
        
        <div class="card p-8 sm:p-10 shadow-lg shadow-textc/5 relative">
            <!-- Brand Section -->
            <div class="text-center mb-10">
                <div class="inline-flex items-center justify-center w-14 h-14 bg-surface rounded-2xl shadow-lg border border-borderc mb-6 transition-transform hover:rotate-3 duration-300">
                    <i data-lucide="gem" class="w-8 h-8 text-primary"></i>
                </div>
                <h1 class="text-xl font-bold tracking-tight text-textc uppercase leading-none">PUTRA MULYADI</h1>
                <p class="text-[10px] font-bold text-mutedc uppercase tracking-[0.2em] mt-2">GOLD & SILVER</p>
                <div class="mt-4 h-px w-10 bg-borderc mx-auto"></div>
                <p class="text-[10px] text-mutedc mt-4 font-bold uppercase tracking-[0.1em]">
                    Authenticity Verification System
                </p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-6" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <!-- Email Address -->
                <div class="space-y-1.5">
                    <label for="email" class="text-[10px] font-bold text-mutedc uppercase tracking-wider ml-1">Account ID</label>
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-borderc">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </div>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                               class="input pl-11 font-semibold border-borderc focus:bg-surface placeholder:text-borderc text-sm" placeholder="your@email.com">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <!-- Password -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between ml-1">
                        <label for="password" class="text-[10px] font-bold text-mutedc uppercase tracking-wider">Access Token</label>
                        @if (Route::has('password.request'))
                            <a class="text-[9px] font-bold text-primary hover:text-primaryHover uppercase tracking-widest transition-colors" href="{{ route('password.request') }}">
                                Lost?
                            </a>
                        @endif
                    </div>
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-borderc">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                        </div>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                               class="input pl-11 font-semibold border-borderc focus:bg-surface placeholder:text-borderc text-sm" placeholder="••••••••">
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <!-- Remember Me -->
                <div class="flex items-center ml-1">
                    <input id="remember_me" type="checkbox" name="remember" 
                           class="w-4 h-4 rounded border-borderc text-primary focus:ring-primary/10 transition-all cursor-pointer">
                    <label for="remember_me" class="ms-2 text-[10px] font-bold text-mutedc uppercase tracking-wider cursor-pointer">Stay authorized</label>
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn-primary w-full py-4 text-xs uppercase tracking-[0.2em] font-bold rounded-xl active:scale-95 transition-all">
                        Validate & Enter
                    </button>
                </div>
            </form>

            <!-- Footer -->
            <div class="mt-12 text-center border-t border-borderc pt-8">
                <p class="text-[9px] font-bold text-mutedc uppercase tracking-[0.2em] leading-relaxed">
                    &copy; {{ date('Y') }} PMGS Enterprise Security<br>All Rights Reserved
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>
