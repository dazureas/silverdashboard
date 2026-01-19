<x-guest-layout>
    <div class="card p-8 sm:p-10 animate-in fade-in zoom-in-95 duration-500">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-12 h-12 bg-slate-100 rounded-xl mb-4 text-slate-500">
                <i data-lucide="key-round" class="w-6 h-6"></i>
            </div>
            <h2 class="text-xl font-bold tracking-tight text-slate-900 uppercase">Reset Key</h2>
            <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                Provide your account identifier to receive a secure recovery link.
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-6" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
            @csrf

            <!-- Email Address -->
            <div class="space-y-2">
                <label for="email" class="text-xs font-semibold text-slate-500 uppercase tracking-wider ml-1">Email Identifier</label>
                <div class="relative group">
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 group-focus-within:text-indigo-500 transition-colors">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </div>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="input pl-11 font-medium bg-slate-50 border-none focus:bg-white transition-all" placeholder="name@company.com">
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="pt-2">
                <button type="submit" class="btn-secondary w-full py-3.5 text-xs uppercase tracking-widest font-bold rounded-xl shadow-lg">
                    Send Recovery Link
                </button>
            </div>

            <div class="text-center pt-2">
                <a href="{{ route('login') }}" class="text-[10px] font-bold text-indigo-600 hover:text-indigo-700 uppercase tracking-widest transition-colors">
                    Back to Authorize
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>
