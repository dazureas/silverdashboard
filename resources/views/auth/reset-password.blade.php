<x-guest-layout>
    <div class="card p-8 sm:p-10 animate-in fade-in zoom-in-95 duration-500">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-12 h-12 bg-indigo-50 rounded-xl mb-4 text-indigo-600">
                <i data-lucide="shield-lock" class="w-6 h-6"></i>
            </div>
            <h2 class="text-xl font-bold tracking-tight text-slate-900 uppercase">New Key</h2>
            <p class="text-xs text-slate-500 mt-2">
                Define your new security credentials below.
            </p>
        </div>

        <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
            @csrf

            <!-- Password Reset Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Email Address -->
            <div class="space-y-2">
                <label for="email" class="text-xs font-semibold text-slate-500 uppercase tracking-wider ml-1">Email Address</label>
                <div class="relative group">
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 group-focus-within:text-indigo-500 transition-colors">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </div>
                    <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus
                           class="input pl-11 font-medium bg-slate-50 border-none transition-all" readonly>
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="space-y-2">
                <label for="password" class="text-xs font-semibold text-slate-500 uppercase tracking-wider ml-1">New Password</label>
                <div class="relative group">
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 group-focus-within:text-indigo-500 transition-colors">
                        <i data-lucide="lock" class="w-4 h-4"></i>
                    </div>
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                           class="input pl-11 font-medium bg-slate-50 border-none focus:bg-white transition-all" placeholder="••••••••">
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div class="space-y-2">
                <label for="password_confirmation" class="text-xs font-semibold text-slate-500 uppercase tracking-wider ml-1">Verify Key</label>
                <div class="relative">
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400">
                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                    </div>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                           class="input pl-11 font-medium bg-slate-50 border-none focus:bg-white transition-all" placeholder="••••••••">
                </div>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="pt-2">
                <button type="submit" class="btn-primary w-full py-3.5 text-xs uppercase tracking-widest font-bold rounded-xl shadow-lg">
                    Update Authorization
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>
