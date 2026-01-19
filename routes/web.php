<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VerifyController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductVariantController;
use App\Http\Controllers\SerialItemController;
use Illuminate\Support\Facades\Route;

Route::get('/v/{token}', [VerifyController::class, 'show'])
    ->name('verify')
    ->middleware('throttle:60,1');

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\SerialItem;
use App\Models\ScanLog;

Route::get('/dashboard', function () {
    $stats = [
        'total_products' => Product::count(),
        'total_variants' => ProductVariant::count(),
        'total_serials' => SerialItem::count(),
        'total_scans_today' => ScanLog::whereDate('scanned_at', now()->toDateString())->count(),
        'active_serials' => SerialItem::where('status', 'active')->count(),
        'inactive_serials' => SerialItem::where('status', 'inactive')->count(),
    ];

    $recent_scans = ScanLog::with('serialItem.variant.product')
        ->latest('scanned_at')
        ->limit(10)
        ->get();

    return view('dashboard', compact('stats', 'recent_scans'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // QR Scan Feature
    Route::get('/scan', function () {
        return view('admin.scan');
    })->name('admin.scan');

    // Silver Dashboard Admin Routes
    Route::resource('products', ProductController::class);
    Route::get('/products/{product}/variants', [SerialItemController::class, 'variantsByProduct'])->name('products.variants');
    Route::resource('product-variants', ProductVariantController::class);
    
    Route::prefix('serial-items')->name('serial-items.')->group(function () {
        Route::get('/', [SerialItemController::class, 'index'])->name('index');
        Route::get('/create', [SerialItemController::class, 'create'])->name('create');
        Route::post('/', [SerialItemController::class, 'store'])->name('store');
        
        // Bulk
        Route::get('/bulk', [SerialItemController::class, 'bulk'])->name('bulk.form');
        Route::post('/bulk', [SerialItemController::class, 'bulkGenerate'])->name('bulk');
        
        // Import
        Route::get('/import', [SerialItemController::class, 'import'])->name('import.form');
        Route::post('/import', [SerialItemController::class, 'importCsv'])->name('import');
        
        // Tools
        Route::patch('/{id}/toggle', [SerialItemController::class, 'toggleStatus'])->name('toggle');
        Route::post('/{id}/regenerate-qr', [SerialItemController::class, 'regenerateQr'])->name('regenerate-qr');
        Route::get('/export-pdf', [SerialItemController::class, 'exportPdf'])->name('export-pdf');
        Route::get('/{id}/download-qr', [SerialItemController::class, 'downloadQr'])->name('download-qr');
    });
});

require __DIR__.'/auth.php';
