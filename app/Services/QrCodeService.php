<?php

namespace App\Services;

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\SerialItem;

class QrCodeService
{
    /**
     * Generate a unique token for serial item.
     */
    public function generateUniqueToken(): string
    {
        $token = bin2hex(random_bytes(32)); // 64 chars
        
        while (SerialItem::where('verify_token', $token)->exists()) {
            $token = bin2hex(random_bytes(32));
        }

        return $token;
    }

    /**
     * Generate and save QR code for a given token.
     * 
     * @param string $token
     * @return string Path to the saved QR code
     */
    public function generateForToken(string $token): string
    {
        // Guard check for required extensions
        if (!extension_loaded('gd') && !extension_loaded('imagick')) {
            throw new \RuntimeException("QR generator membutuhkan ext-gd atau ext-imagick untuk menghasilkan PNG.");
        }

        $url = config('app.url') . '/v/' . $token;
        $path = "qrcodes/{$token}.png";
        
        // Version 6.x uses constructor directly
        $qrCode = new QrCode(
            data: $url,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 300,
            margin: 10
        );

        $writer = new PngWriter();
        $result = $writer->write($qrCode);
        
        // Save the PNG bytes string to storage
        Storage::disk('public')->put($path, $result->getString());

        return $path;
    }
}
