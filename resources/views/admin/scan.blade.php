<x-admin-layout title="Scan/Test QR">
    <div class="max-w-4xl mx-auto py-4">
        <div class="mb-10 text-center">
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">QR Verification Center</h2>
            <p class="text-slate-500 font-bold mt-2 uppercase tracking-widest text-xs">Test and verify authenticity tokens</p>
        </div>

        <div x-data="{ tab: 'camera', manualToken: '', manualResult: null }" class="space-y-6">
            <!-- Tab Switcher -->
            <div class="flex p-1.5 bg-slate-100 rounded-2xl w-fit mx-auto shadow-inner ring-1 ring-slate-200">
                <button 
                    @click="tab = 'camera'" 
                    :class="tab === 'camera' ? 'bg-white text-indigo-600 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                    class="flex items-center gap-2 px-6 py-2.5 rounded-xl text-sm font-black transition-all duration-200"
                >
                    <i data-lucide="camera" class="w-4 h-4"></i>
                    Scan via Camera
                </button>
                <button 
                    @click="tab = 'manual'" 
                    :class="tab === 'manual' ? 'bg-white text-indigo-600 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                    class="flex items-center gap-2 px-6 py-2.5 rounded-xl text-sm font-black transition-all duration-200"
                >
                    <i data-lucide="keyboard" class="w-4 h-4"></i>
                    Manual Test
                </button>
            </div>

            <!-- Tab Content: Camera -->
            <div x-show="tab === 'camera'" class="animate-in fade-in zoom-in-95 duration-300">
                <div class="bg-white rounded-[2.5rem] p-8 border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden relative">
                    <div id="reader" class="rounded-3xl overflow-hidden bg-slate-900 border-4 border-slate-100 aspect-square md:aspect-video w-full"></div>
                    
                    <div class="mt-8 flex flex-col items-center gap-4">
                        <div class="flex gap-4">
                            <button id="start-btn" class="flex items-center gap-2 bg-indigo-600 text-white px-8 py-3 rounded-xl font-black text-sm shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition-all active:scale-95">
                                <i data-lucide="play" class="w-4 h-4"></i>
                                Start Scanner
                            </button>
                            <button id="stop-btn" class="hidden items-center gap-2 bg-rose-500 text-white px-8 py-3 rounded-xl font-black text-sm shadow-lg shadow-rose-100 hover:bg-rose-600 transition-all active:scale-95">
                                <i data-lucide="square" class="w-4 h-4"></i>
                                Stop Scanner
                            </button>
                        </div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest text-center">Permit camera access to start scanning</p>
                    </div>
                </div>
            </div>

            <!-- Tab Content: Manual -->
            <div x-show="tab === 'manual'" class="animate-in fade-in zoom-in-95 duration-300">
                <div class="bg-white rounded-[2.5rem] p-10 border border-slate-200 shadow-xl shadow-slate-200/50">
                    <div class="max-w-md mx-auto space-y-6">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-indigo-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                <i data-lucide="fingerprint" class="w-8 h-8 text-indigo-600"></i>
                            </div>
                            <h3 class="text-xl font-black text-slate-900">Manual Verification</h3>
                            <p class="text-sm font-bold text-slate-400 uppercase tracking-tight mt-1">Paste URL or Input Token</p>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block px-1">Token / URL</label>
                                <input 
                                    type="text" 
                                    x-model="manualToken"
                                    placeholder="Paste verification link or token..."
                                    class="w-full rounded-2xl border-slate-200 bg-slate-50 focus:bg-white focus:ring-4 focus:ring-indigo-50 focus:border-indigo-500 transition-all py-4 px-6 text-sm font-bold"
                                >
                            </div>
                            <button 
                                @click="
                                    let token = manualToken.trim();
                                    if(token.includes('/v/')) {
                                        window.open(token, '_blank');
                                    } else if(token) {
                                        window.open('{{ url('/v') }}/' + token, '_blank');
                                    } else {
                                        alert('Please enter a valid token or URL');
                                    }
                                "
                                class="w-full bg-slate-900 text-white py-4 rounded-2xl font-black text-sm shadow-xl shadow-slate-200 hover:bg-slate-800 transition-all active:scale-[0.98]"
                            >
                                Verify Authenticity
                            </button>
                        </div>
                        
                        <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100 flex gap-4 items-start">
                             <div class="shrink-0 pt-1">
                                <i data-lucide="info" class="w-5 h-5 text-indigo-500"></i>
                             </div>
                             <p class="text-xs font-bold text-slate-500 leading-relaxed italic">
                                Fallback ini digunakan jika perangkat tidak memiliki kamera atau akses ditolak. Masukkan token (32 karakter) atau URL lengkap.
                             </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const html5QrCode = new Html5Qrcode("reader");
            const startBtn = document.getElementById('start-btn');
            const stopBtn = document.getElementById('stop-btn');

            startBtn.addEventListener('click', () => {
                const config = { fps: 10, qrbox: { width: 250, height: 250 } };
                
                html5QrCode.start(
                    { facingMode: "environment" }, 
                    config, 
                    (decodedText, decodedResult) => {
                        // success
                        console.log(`Scan result: ${decodedText}`);
                        
                        let targetUrl = decodedText;
                        if(!targetUrl.includes(window.location.host) && !targetUrl.includes('/v/')) {
                            // if it's just a token
                             targetUrl = '{{ url('/v') }}/' + decodedText;
                        }
                        
                        window.open(targetUrl, '_blank');
                        
                        // maybe stop after success?
                        // html5QrCode.stop(); 
                    },
                    (errorMessage) => {
                        // error (too frequent to log)
                    }
                ).then(() => {
                    startBtn.classList.add('hidden');
                    stopBtn.classList.remove('hidden');
                    stopBtn.style.display = 'flex';
                }).catch(err => {
                    console.error(`Unable to start scanning, error: ${err}`);
                    alert('Gagal mengakses kamera. Pastikan izin diberikan dan menggunakan HTTPS.');
                });
            });

            stopBtn.addEventListener('click', () => {
                html5QrCode.stop().then((ignore) => {
                    startBtn.classList.remove('hidden');
                    stopBtn.classList.add('hidden');
                    stopBtn.style.display = 'none';
                }).catch((err) => {
                    console.error(`Unable to stop scanning, error: ${err}`);
                });
            });
        });
    </script>
    @endpush
</x-admin-layout>
