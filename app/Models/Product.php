<?php

namespace App\Models;

use App\Helpers\BarcodeHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    protected $fillable = ['name', 'description', 'price', 'prefix', 'barcode', 'barcode_img'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->barcode)) {
                $product->barcode = BarcodeHelper::generateUniqueBarcode($product->prefix);
            }
        });
    }

    protected static function booted()
    {
        static::deleting(function ($product) {
            if ($product->barcode_img && Storage::disk('public')->exists($product->barcode_img)) {
                Storage::disk('public')->delete($product->barcode_img);
            }
        });
    }

}
