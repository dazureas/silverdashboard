<?php

namespace App\Services;

use App\Models\SerialItem;
use App\Models\ProductVariant;
use Illuminate\Support\Str;

class SerialNumberService
{
    /**
     * Generate Serial Number based on format:
     * PMGS-{WG}-{YYMM}-{RAND}-{SEQ}
     * 
     * example: PMGS-005G-2601-K7D9F2-000123
     */
    public function generate(ProductVariant $variant): string
    {
        $wg = str_pad((int)$variant->weight_gram, 3, '0', STR_PAD_LEFT) . 'G';
        $yymm = now()->format('ym');
        $rand = strtoupper(Str::random(6));
        
        // Use variant-specific sequence
        $lastItem = SerialItem::where('product_variant_id', $variant->id)
            ->where('serial_number', 'like', "PMGS-{$wg}-{$yymm}-%")
            ->latest()
            ->first();

        $seq = 1;
        if ($lastItem) {
            // Extract sequence from PMGS-005G-2601-K7D9F2-000123
            $parts = explode('-', $lastItem->serial_number);
            if (count($parts) === 5) {
                $seq = (int)$parts[4] + 1;
            }
        }
        
        $seqStr = str_pad($seq, 6, '0', STR_PAD_LEFT);
        $serial = "PMGS-{$wg}-{$yymm}-{$rand}-{$seqStr}";

        // Final safety check for uniqueness
        if (SerialItem::where('serial_number', $serial)->exists()) {
            return $this->generate($variant); // Recursive retry if collision
        }

        return $serial;
    }

    /**
     * Generate a cryptographically secure token (64 chars).
     */
    public function generateSecureToken(): string
    {
        $token = bin2hex(random_bytes(32)); // 32 bytes = 64 hex characters
        
        while (SerialItem::where('verify_token', $token)->exists()) {
            $token = bin2hex(random_bytes(32));
        }

        return $token;
    }
}
