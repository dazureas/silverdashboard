<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScanLog extends Model
{
    protected $fillable = [
        'serial_item_id', 
        'ip_address', 
        'user_agent', 
        'scanned_at'
    ];

    protected $casts = [
        'scanned_at' => 'datetime',
    ];

    public function serialItem()
    {
        return $this->belongsTo(SerialItem::class);
    }
}
