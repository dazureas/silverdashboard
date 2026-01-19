<!DOCTYPE html>
<html>
<head>
    <style>
        @page { margin: 1cm; }
        body { font-family: 'Helvetica', sans-serif; margin: 0; padding: 0; }
        .grid { width: 100%; border-collapse: collapse; }
        .label-container {
            width: 31%;
            display: inline-block;
            margin: 1%;
            padding: 10px;
            border: 1px dashed #ccc;
            text-align: center;
            vertical-align: top;
            box-sizing: border-box;
            border-radius: 5px;
        }
        .qr-code { width: 100px; height: 100px; margin-bottom: 5px; }
        .product-name { font-size: 10pt; font-weight: bold; margin-bottom: 2px; height: 15px; overflow: hidden; }
        .variant-info { font-size: 8pt; color: #555; margin-bottom: 2px; }
        .serial-number { font-size: 9pt; font-weight: bold; color: #000; font-family: 'Courier', monospace; }
        .footer { font-size: 6pt; color: #888; margin-top: 5px; }
    </style>
</head>
<body>
    @foreach($items as $item)
        <div class="label-container">
            @php
                $qrFile = storage_path('app/public/' . $item->qr_path);
                $qrBase64 = '';
                if (file_exists($qrFile)) {
                    $qrBase64 = base64_encode(file_get_contents($qrFile));
                }
            @endphp
            
            @if($qrBase64)
                <img src="data:image/png;base64,{{ $qrBase64 }}" class="qr-code">
            @else
                <div style="width:100px; height:100px; background:#eee; margin:0 auto">QR Missing</div>
            @endif

            <div class="product-name">{{ $item->variant->product->name }}</div>
            <div class="variant-info">{{ $item->variant->weight_gram }}gr - {{ $item->variant->product->category }}</div>
            <div class="serial-number">{{ $item->serial_number }}</div>
            <div class="footer text-uppercase">AUTHENTIC SILVER</div>
        </div>
    @endforeach
</body>
</html>
