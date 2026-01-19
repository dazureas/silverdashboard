<?php

namespace App\Http\Controllers;

use App\Models\SerialItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\QrCodeService;
use App\Services\SerialNumberService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class SerialItemController extends Controller
{
    protected $qrService;
    protected $serialService;

    public function __construct(QrCodeService $qrService, SerialNumberService $serialService)
    {
        $this->qrService = $qrService;
        $this->serialService = $serialService;
    }

    public function index(Request $request)
    {
        $query = SerialItem::with(['variant.product']);

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('serial_number', 'like', '%' . $request->search . '%')
                  ->orWhere('verify_token', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('product_id')) {
            $query->whereHas('variant', function($q) use ($request) {
                $q->where('product_id', $request->product_id);
            });
        }

        if ($request->filled('variant_id')) {
            $query->where('product_variant_id', $request->variant_id);
        }

        $serialItems = $query->latest()->paginate(20);
        $products = Product::orderBy('name')->get();
        $variants = $request->filled('product_id') 
            ? ProductVariant::where('product_id', $request->product_id)->get() 
            : collect();

        return view('admin.serial-items.index', compact('serialItems', 'products', 'variants'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();
        return view('admin.serial-items.create', compact('products'));
    }

    public function bulk()
    {
        $products = Product::orderBy('name')->get();
        return view('admin.serial-items.bulk', compact('products'));
    }

    public function import()
    {
        return view('admin.serial-items.import');
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_variant_id' => 'required|exists:product_variants,id',
            'serial_number' => 'nullable|unique:serial_items,serial_number',
        ]);

        $variant = ProductVariant::findOrFail($request->product_variant_id);
        
        // If serial number is empty, generate automatically
        $serialNumber = $request->serial_number ?: $this->serialService->generate($variant);
        $token = $this->qrService->generateUniqueToken();
        $qrPath = $this->qrService->generateForToken($token);

        SerialItem::create([
            'product_variant_id' => $variant->id,
            'serial_number' => $serialNumber,
            'verify_token' => $token,
            'qr_path' => $qrPath,
            'status' => 'active',
        ]);

        return redirect()->route('serial-items.index')->with('success', 'Serial item manual berhasil ditambahkan.');
    }

    public function bulkGenerate(Request $request)
    {
        $request->validate([
            'product_variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer|min:1|max:200',
        ]);

        $variant = ProductVariant::findOrFail($request->product_variant_id);

        for ($i = 0; $i < $request->quantity; $i++) {
            $serialNumber = $this->serialService->generate($variant);
            $token = $this->qrService->generateUniqueToken();
            $qrPath = $this->qrService->generateForToken($token);

            SerialItem::create([
                'product_variant_id' => $variant->id,
                'serial_number' => $serialNumber,
                'verify_token' => $token,
                'qr_path' => $qrPath,
                'status' => 'active',
            ]);
        }

        return redirect()->route('serial-items.index')->with('success', $request->quantity . ' Serial items bulk berhasil dibuat.');
    }

    public function importCsv(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $path = $request->file('csv_file')->getRealPath();
        $data = array_map('str_getcsv', file($path));
        
        $header = array_shift($data);
        $mapping = array_flip($header);

        $count = 0;
        $errors = [];

        foreach ($data as $index => $row) {
            try {
                $serialNumberInput = $row[$mapping['serial_number']] ?? null;
                $variantId = $row[$mapping['product_variant_id']] ?? null;

                if (!$variantId) {
                    $errors[] = "Baris " . ($index + 2) . ": product_variant_id kosong.";
                    continue;
                }

                $variant = ProductVariant::find($variantId);
                if (!$variant) {
                    $errors[] = "Baris " . ($index + 2) . ": Varian ID {$variantId} tidak ditemukan.";
                    continue;
                }

                // If serial in CSV is empty, generate one
                $serialNumber = $serialNumberInput ?: $this->serialService->generate($variant);

                if (SerialItem::where('serial_number', $serialNumber)->exists()) {
                    $errors[] = "Baris " . ($index + 2) . ": Serial {$serialNumber} duplikat.";
                    continue;
                }

                $token = $this->qrService->generateUniqueToken();
                $qrPath = $this->qrService->generateForToken($token);

                SerialItem::create([
                    'product_variant_id' => $variantId,
                    'serial_number' => $serialNumber,
                    'verify_token' => $token,
                    'qr_path' => $qrPath,
                    'status' => 'active',
                ]);
                $count++;
            } catch (\Exception $e) {
                $errors[] = "Baris " . ($index + 2) . ": Error parsing data.";
            }
        }

        $msg = $count . ' Serial items hasil import berhasil diproses.';
        if (!empty($errors)) {
            $msg .= ' Masalah: ' . implode(', ', array_slice($errors, 0, 3));
        }

        return redirect()->route('serial-items.index')->with('success', $msg);
    }

    public function toggleStatus($id)
    {
        $item = SerialItem::findOrFail($id);
        $item->status = $item->status == 'active' ? 'inactive' : 'active';
        $item->save();

        return redirect()->back()->with('success', 'Status serial diperbarui.');
    }

    public function exportPdf(Request $request)
    {
        $query = SerialItem::with(['variant.product']);

        if ($request->filled('variant_id')) {
            $query->where('product_variant_id', $request->variant_id);
        }

        $items = $query->latest()->get();

        if ($items->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data untuk diekspor.');
        }

        return Pdf::loadView('admin.serial-items.pdf', compact('items'))
            ->setPaper('a4', 'portrait')
            ->download('PMGS-Labels-' . now()->format('YmdHis') . '.pdf');
    }

    public function downloadQr($id)
    {
        $item = SerialItem::findOrFail($id);
        if ($item->qr_path && Storage::disk('public')->exists($item->qr_path)) {
            return Storage::disk('public')->download($item->qr_path, "QR-{$item->serial_number}.png");
        }
        return redirect()->back()->with('error', 'File QR tidak ditemukan.');
    }

    public function variantsByProduct(Product $product)
    {
        return response()->json($product->variants);
    }

    public function regenerateQr($id)
    {
        $item = SerialItem::findOrFail($id);
        
        if (!$item->verify_token) {
            $item->verify_token = $this->qrService->generateUniqueToken();
        }

        $qrPath = $this->qrService->generateForToken($item->verify_token);
        $item->qr_path = $qrPath;
        $item->save();

        return redirect()->back()->with('success', 'QR Code berhasil dibuat ulang.');
    }
}
