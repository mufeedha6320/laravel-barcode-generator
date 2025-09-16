<?php

namespace App\Http\Controllers;

use App\DataTables\ProductsDataTable;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\DataTables;

class ProductController extends Controller
{
    public function index(ProductsDataTable $dataTable)
    {
        return $dataTable->render('product');
    }
  
    public function create() {}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'prefix' => 'required|string|max:255',
        ]);

        $product = Product::create($validated);

        $barcode = (new \Picqer\Barcode\Types\TypeCode128())->getBarcode($product->barcode);

        // PNG
        $renderer = new \Picqer\Barcode\BarcodeGeneratorPNG();
        $barcodeImage= $renderer->getBarcode($product->barcode, $renderer::TYPE_CODE_128);
        $filename = 'barcodes/' . $product->id . '_' . now()->timestamp . '.png';
        Storage::disk('public')->put($filename, $barcodeImage);

        // Save barcode image path to DB
        $product->barcode_img = $filename;
        $product->save();

        // Add full URL to return JSON
        $product->barcode_img_url = asset('storage/' . $filename);

        return response()->json($product);
    }

    public function show(string $id){}
    public function edit(string $id){}

    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
         ]);

        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
             // 'barcode' => \App\Helpers\BarcodeHelper::generateUniqueBarcode($request->prefix),
        ]);

         $barcode = (new \Picqer\Barcode\Types\TypeCode128())->getBarcode($product->barcode);

        $renderer = new \Picqer\Barcode\Renderers\HtmlRenderer();
        $product->barcode_img = $renderer->render($barcode);

        return response()->json($product);
    }


    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        // Delete the barcode image file if it exists
        if ($product->barcode_img && Storage::disk('public')->exists($product->barcode_img)) {
            Storage::disk('public')->delete($product->barcode_img);
        }
        $product->delete();

        return response()->json(['success' => true]);
    }
}
