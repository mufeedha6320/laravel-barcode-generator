<?php

namespace App\Helpers;

use Illuminate\Support\Str;
use App\Models\Product;

class BarcodeHelper
{
    public static function generateUniqueBarcode(string $prefix = ''): string
    {
        do {
            // 12-digit random barcode
            $barcode = $prefix . strtoupper(Str::random(12));
        } while (Product::where('barcode', $barcode)->exists());

        return $barcode;
    }
}
