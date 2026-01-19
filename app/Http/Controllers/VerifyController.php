<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\SerialItem;
use App\Models\ScanLog;

class VerifyController extends Controller
{
    public function show(Request $request, $token)
    {
        $serialItem = SerialItem::with(['variant.product'])
            ->where('verify_token', $token)
            ->first();

        if (!$serialItem || $serialItem->status !== 'active') {
            return view('public.verify-error', [
                'message' => 'Kode tidak valid atau produk tidak terdaftar.'
            ]);
        }

        // Log scan
        ScanLog::create([
            'serial_item_id' => $serialItem->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'scanned_at' => now(),
        ]);

        // Increment and set last scanned
        $serialItem->increment('scans_count');
        $serialItem->update(['last_scanned_at' => now()]);

        return view('public.verify-success', compact('serialItem'));
    }
}
