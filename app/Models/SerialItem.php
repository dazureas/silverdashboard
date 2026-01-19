<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SerialItem extends Model
{
    protected $fillable = [
        'product_variant_id', 
        'serial_number', 
        'verify_token', 
        'status', 
        'qr_path', 
        'scans_count',
        'last_scanned_at'
    ];

    protected $casts = [
        'last_scanned_at' => 'datetime',
    ];

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function scanLogs()
    {
        return $this->hasMany(ScanLog::class);
    }
}
