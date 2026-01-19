<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verification Failure - PMGS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
    <style>body { font-family: 'Outfit', sans-serif; }</style>
</head>
<body class="min-h-full flex items-center justify-center p-4">
    <div class="max-w-md w-full text-center space-y-8">
        <div class="bg-white rounded-[3rem] shadow-2xl p-12 border border-slate-200 relative overflow-hidden animate-in fade-in zoom-in-95 duration-500">
            <!-- Warning Accent -->
            <div class="absolute inset-x-0 top-0 h-2 bg-rose-500"></div>
            
            <div class="w-24 h-24 bg-rose-50 text-rose-500 rounded-full flex items-center justify-center mx-auto mb-8 border border-rose-100 shadow-inner">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            
            <h1 class="text-3xl font-black text-slate-900 tracking-tight mb-4 leading-tight uppercase">Verification Failed</h1>
            <p class="text-slate-500 font-bold text-sm leading-relaxed uppercase tracking-wide">
                {{ $message ?? 'Kode verifikasi tidak valid atau produk ini tidak terdaftar dalam database resmi kami.' }}
            </p>
            
            <div class="mt-10 p-6 bg-slate-50 rounded-2xl border border-slate-100 text-left">
                <h4 class="text-[10px] font-black text-rose-900 uppercase tracking-widest mb-3">Tindakan Disarankan:</h4>
                <ul class="text-[10px] font-bold text-slate-500 space-y-2 uppercase leading-tight">
                    <li class="flex items-start gap-2"><div class="w-1 h-1 bg-rose-400 rounded-full mt-1.5 shrink-0"></div> Mohon periksa kembali link atau QR Code Anda.</li>
                    <li class="flex items-start gap-2"><div class="w-1 h-1 bg-rose-400 rounded-full mt-1.5 shrink-0"></div> Hubungi official store jika Anda yakin ini kesalahan sistem.</li>
                </ul>
            </div>

            <a href="/" class="mt-10 inline-flex items-center gap-2 bg-slate-900 text-white px-10 py-4 rounded-2xl font-black text-sm transition-all hover:bg-rose-600 shadow-xl shadow-slate-200 active:scale-95 uppercase tracking-widest">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Beranda
            </a>
        </div>

        <div class="space-y-1">
             <p class="text-[10px] text-slate-400 font-black uppercase tracking-[0.4em]">PUTRA MULYADI</p>
             <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Officially Handcrafted Gold & Silver</p>
        </div>
    </div>
</body>
</html>
