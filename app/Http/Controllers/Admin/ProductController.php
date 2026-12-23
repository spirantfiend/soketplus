<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'subcategory', 'brand', 'primaryImage', 'variants']);

        if ($request->filled('q')) {
            $term = trim($request->q);
            $words = array_filter(explode(' ', $term));
            
            $query->where(function ($q) use ($words) {
                foreach ($words as $word) {
                    $q->where(function ($sq) use ($word) {
                        $sq->where('name', 'like', "%{$word}%")
                          ->orWhere('sku', 'like', "%{$word}%")
                          ->orWhere('barcode', 'like', "%{$word}%")
                          ->orWhere('model_number', 'like', "%{$word}%")
                          ->orWhere('specifications', 'like', "%{$word}%")
                          ->orWhereHas('brand', fn($bq) => $bq->where('name', 'like', "%{$word}%"))
                          ->orWhereHas('category', fn($cq) => $cq->where('name', 'like', "%{$word}%"));
                    });
                }
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            } elseif ($request->status === 'best_seller') {
                $query->where('is_best_seller', true);
            } elseif ($request->status === 'new_arrival') {
                $query->where('is_new_arrival', true);
            }
        }

        if ($request->boolean('low_stock')) {
            $query->where('stock_quantity', '<=', \Illuminate\Support\Facades\DB::raw('low_stock_threshold'));
        }

        $products = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::parentsOnly()->with('childrenRecursive')->get();
        $brands = Brand::all();

        return view('admin.products.index', compact('products', 'categories', 'brands'));
    }

    public function create()
    {
        $categories = Category::parentsOnly()->with('childrenRecursive')->get();
        $brands = Brand::all();
        $categorySchemas = Category::whereNotNull('attributes_schema')->get(['id', 'attributes_schema'])->pluck('attributes_schema', 'id');

        return view('admin.products.create', compact('categories', 'brands', 'categorySchemas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            // Identification
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:50|unique:products,sku',
            'barcode' => 'nullable|string|max:50',
            'model_number' => 'nullable|string|max:100',
            'product_type' => 'nullable|string|max:50',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'manufacturer' => 'nullable|string|max:150',
            'country_of_origin' => 'nullable|string|max:100',

            // Pricing & Tax
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'compare_at_price' => 'nullable|numeric|min:0',
            'wholesale_price' => 'nullable|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'tax_rate' => 'nullable|numeric|min:0|max:100',

            // Stock & Dimensions
            'stock_quantity' => 'required|integer|min:0',
            'low_stock_threshold' => 'required|integer|min:0',
            'stock_status' => 'nullable|string|in:in_stock,out_of_stock,backorder',
            'weight' => 'nullable|numeric|min:0',
            'length' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'height' => 'nullable|numeric|min:0',

            // Warranty
            'warranty' => 'nullable|boolean',
            'warranty_period' => 'nullable|string|max:150',

            // Descriptions & Tech Specs
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'voltage' => 'nullable|string|max:50',
            'current' => 'nullable|string|max:50',
            'frequency' => 'nullable|string|max:50',
            'power' => 'nullable|string|max:50',
            'material' => 'nullable|string|max:150',
            'color' => 'nullable|string|max:100',
            'size' => 'nullable|string|max:100',
            'video_url' => 'nullable|string|max:255',

            // SEO
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['name']) . '-' . Str::lower(Str::random(4));
        $validated['manufacturer'] = $validated['manufacturer'] ?: 'Soket Plus';
        $validated['country_of_origin'] = $validated['country_of_origin'] ?: 'Bangladesh';
        $validated['stock_status'] = $validated['stock_status'] ?: ($validated['stock_quantity'] > 0 ? 'in_stock' : 'out_of_stock');
        $validated['warranty'] = $request->boolean('warranty', true);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_best_seller'] = $request->boolean('is_best_seller');
        $validated['is_new_arrival'] = $request->boolean('is_new_arrival', true);
        $validated['is_deal'] = $request->boolean('is_deal');
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['published_at'] = now();

        // Parse features and applications from textarea lines
        if ($request->filled('features_text')) {
            $validated['features'] = array_values(array_filter(array_map('trim', explode("\n", $request->features_text))));
        }
        if ($request->filled('applications_text')) {
            $validated['applications'] = array_values(array_filter(array_map('trim', explode("\n", $request->applications_text))));
        }

        // Process specifications array from form
        if ($request->filled('spec_keys') && $request->filled('spec_values')) {
            $specs = [];
            foreach ($request->spec_keys as $i => $key) {
                if (!empty($key) && isset($request->spec_values[$i])) {
                    $specs[$key] = $request->spec_values[$i];
                }
            }
            $validated['specifications'] = $specs;
        }

        $product = Product::create($validated);

        // Variations
        if ($request->has('variants')) {
            foreach ($request->variants as $variantData) {
                if (!empty($variantData['name']) && isset($variantData['price'])) {
                    $product->variants()->create([
                        'name' => $variantData['name'],
                        'sku' => $variantData['sku'] ?? null,
                        'price' => $variantData['price'],
                        'stock_quantity' => $variantData['stock_quantity'] ?? 0,
                        'color' => $variantData['color'] ?? null,
                        'size' => $variantData['size'] ?? null,
                        'amp_rating' => $variantData['amp_rating'] ?? null,
                        'voltage' => $variantData['voltage'] ?? null,
                        'wattage' => $variantData['wattage'] ?? null,
                        'is_active' => $variantData['is_active'] ?? true,
                    ]);
                }
            }
        }

        // Sync with primary category and subcategory in pivot table
        $catIds = array_filter([$product->category_id, $product->subcategory_id]);
        $product->categories()->syncWithoutDetaching($catIds);

        // Primary Image (Fallback vector icon if no file)
        $imageType = 'switch';
        if (str_contains(strtolower($product->name), 'mcb') || str_contains(strtolower($product->name), 'breaker')) {
            $imageType = 'mcb';
        } elseif (str_contains(strtolower($product->name), 'socket')) {
            $imageType = 'socket';
        } elseif (str_contains(strtolower($product->name), 'cable') || str_contains(strtolower($product->name), 'wire')) {
            $imageType = 'cable';
        } elseif (str_contains(strtolower($product->name), 'light') || str_contains(strtolower($product->name), 'bay')) {
            $imageType = 'lighting';
        } elseif (str_contains(strtolower($product->name), 'smart')) {
            $imageType = 'smart';
        }

        ProductImage::create([
            'product_id' => $product->id,
            'image_path' => "/images/products/{$imageType}.svg",
            'is_primary' => true,
            'display_order' => 1,
        ]);

        return redirect()->route('admin.products.index')->with('success', "Product '{$product->name}' created successfully.");
    }

    public function edit($id)
    {
        $product = Product::with(['category', 'subcategory', 'brand', 'variants', 'images'])->findOrFail($id);
        $categories = Category::parentsOnly()->with('childrenRecursive')->get();
        $brands = Brand::all();
        $categorySchemas = Category::whereNotNull('attributes_schema')->get(['id', 'attributes_schema'])->pluck('attributes_schema', 'id');

        return view('admin.products.edit', compact('product', 'categories', 'brands', 'categorySchemas'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            // Identification
            'name' => 'required|string|max:255',
            'sku' => "required|string|max:50|unique:products,sku,{$id}",
            'barcode' => 'nullable|string|max:50',
            'model_number' => 'nullable|string|max:100',
            'product_type' => 'nullable|string|max:50',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'manufacturer' => 'nullable|string|max:150',
            'country_of_origin' => 'nullable|string|max:100',

            // Pricing & Tax
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'compare_at_price' => 'nullable|numeric|min:0',
            'wholesale_price' => 'nullable|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'tax_rate' => 'nullable|numeric|min:0|max:100',

            // Stock & Dimensions
            'stock_quantity' => 'required|integer|min:0',
            'low_stock_threshold' => 'required|integer|min:0',
            'stock_status' => 'nullable|string|in:in_stock,out_of_stock,backorder',
            'weight' => 'nullable|numeric|min:0',
            'length' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'height' => 'nullable|numeric|min:0',

            // Warranty
            'warranty' => 'nullable|boolean',
            'warranty_period' => 'nullable|string|max:150',

            // Descriptions & Tech Specs
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'voltage' => 'nullable|string|max:50',
            'current' => 'nullable|string|max:50',
            'frequency' => 'nullable|string|max:50',
            'power' => 'nullable|string|max:50',
            'material' => 'nullable|string|max:150',
            'color' => 'nullable|string|max:100',
            'size' => 'nullable|string|max:100',
            'video_url' => 'nullable|string|max:255',

            // SEO
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
        ]);

        $validated['warranty'] = $request->boolean('warranty', true);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_best_seller'] = $request->boolean('is_best_seller');
        $validated['is_new_arrival'] = $request->boolean('is_new_arrival');
        $validated['is_deal'] = $request->boolean('is_deal');
        $validated['is_active'] = $request->boolean('is_active');

        // Parse features and applications
        if ($request->has('features_text')) {
            $validated['features'] = array_values(array_filter(array_map('trim', explode("\n", $request->features_text))));
        }
        if ($request->has('applications_text')) {
            $validated['applications'] = array_values(array_filter(array_map('trim', explode("\n", $request->applications_text))));
        }

        // Specifications
        if ($request->filled('spec_keys') && $request->filled('spec_values')) {
            $specs = [];
            foreach ($request->spec_keys as $i => $key) {
                if (!empty($key) && isset($request->spec_values[$i])) {
                    $specs[$key] = $request->spec_values[$i];
                }
            }
            $validated['specifications'] = $specs;
        }

        $product->update($validated);

        // Variations
        if ($request->has('variants')) {
            $existingVariantIds = [];
            foreach ($request->variants as $variantData) {
                if (!empty($variantData['name']) && isset($variantData['price'])) {
                    $variant = $product->variants()->updateOrCreate(
                        ['id' => $variantData['id'] ?? null],
                        [
                            'name' => $variantData['name'],
                            'sku' => $variantData['sku'] ?? null,
                            'price' => $variantData['price'],
                            'stock_quantity' => $variantData['stock_quantity'] ?? 0,
                            'color' => $variantData['color'] ?? null,
                            'size' => $variantData['size'] ?? null,
                            'amp_rating' => $variantData['amp_rating'] ?? null,
                            'voltage' => $variantData['voltage'] ?? null,
                            'wattage' => $variantData['wattage'] ?? null,
                            'is_active' => $variantData['is_active'] ?? true,
                        ]
                    );
                    $existingVariantIds[] = $variant->id;
                }
            }
            // Delete removed variants
            if (!empty($existingVariantIds)) {
                $product->variants()->whereNotIn('id', $existingVariantIds)->delete();
            } else {
                $product->variants()->delete();
            }
        } else {
            $product->variants()->delete();
        }

        // Sync with categories pivot
        $catIds = array_filter([$product->category_id, $product->subcategory_id]);
        $product->categories()->syncWithoutDetaching($catIds);

        return redirect()->route('admin.products.index')->with('success', "Product updated successfully.");
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', "Product deleted successfully.");
    }

    public function bulkStockUpdate(Request $request)
    {
        $request->validate([
            'stocks' => 'required|array',
            'stocks.*' => 'integer|min:0',
        ]);

        foreach ($request->stocks as $productId => $qty) {
            Product::where('id', $productId)->update([
                'stock_quantity' => $qty,
                'stock_status' => $qty > 0 ? 'in_stock' : 'out_of_stock',
            ]);
        }

        return back()->with('success', 'Stock quantities updated successfully.');
    }

    public function duplicate($id)
    {
        $product = Product::findOrFail($id);
        $newProduct = $product->replicate();
        $newProduct->name = $newProduct->name . ' (Copy)';
        $newProduct->sku = $newProduct->sku . '-COPY-' . \Illuminate\Support\Str::random(4);
        $newProduct->slug = \Illuminate\Support\Str::slug($newProduct->name) . '-' . \Illuminate\Support\Str::random(4);
        $newProduct->save();

        // Copy variants
        foreach ($product->variants as $variant) {
            $newVariant = $variant->replicate();
            $newVariant->product_id = $newProduct->id;
            $newVariant->sku = $newVariant->sku ? $newVariant->sku . '-COPY-' . \Illuminate\Support\Str::random(4) : null;
            $newVariant->save();
        }

        // Copy images
        foreach ($product->images as $image) {
            $newImage = $image->replicate();
            $newImage->product_id = $newProduct->id;
            $newImage->save();
        }

        return redirect()->route('admin.products.edit', $newProduct->id)->with('success', 'Product duplicated. You can now edit the copy.');
    }

    public function restore($id)
    {
        $product = Product::withTrashed()->findOrFail($id);
        $product->restore();

        return redirect()->back()->with('success', "Product '{$product->name}' restored successfully.");
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|string',
            'product_ids' => 'required|array',
            'product_ids.*' => 'integer',
        ]);

        $action = $request->action;
        $ids = $request->product_ids;

        switch ($action) {
            case 'delete':
                Product::whereIn('id', $ids)->delete();
                $msg = 'Selected products deleted.';
                break;
            case 'restore':
                Product::withTrashed()->whereIn('id', $ids)->restore();
                $msg = 'Selected products restored.';
                break;
            case 'publish':
                Product::whereIn('id', $ids)->update(['is_active' => true]);
                $msg = 'Selected products published.';
                break;
            case 'unpublish':
                Product::whereIn('id', $ids)->update(['is_active' => false]);
                $msg = 'Selected products unpublished.';
                break;
            case 'feature':
                Product::whereIn('id', $ids)->update(['is_featured' => true]);
                $msg = 'Selected products featured.';
                break;
            case 'unfeature':
                Product::whereIn('id', $ids)->update(['is_featured' => false]);
                $msg = 'Selected products removed from featured.';
                break;
            case 'change_category':
                $request->validate(['bulk_category_id' => 'required|exists:categories,id']);
                Product::whereIn('id', $ids)->update(['category_id' => $request->bulk_category_id]);
                // We should also sync the pivot
                foreach ($ids as $id) {
                    $p = Product::find($id);
                    if($p) $p->categories()->syncWithoutDetaching([$request->bulk_category_id]);
                }
                $msg = 'Category updated for selected products.';
                break;
            case 'change_price':
                $request->validate(['price_modifier' => 'required|numeric']);
                $modifier = (float)$request->price_modifier;
                foreach ($ids as $id) {
                    $p = Product::find($id);
                    if ($p) {
                        // For example: if price_modifier is passed as an absolute value or percentage
                        // Here we assume it directly replaces the price. Or if it's relative, we would do calculation.
                        // Assuming it's a fixed new price for simplicity of 'change price' bulk action
                        $p->price = $modifier;
                        $p->save();
                    }
                }
                $msg = 'Price updated for selected products.';
                break;
            case 'change_stock':
                $request->validate(['bulk_stock' => 'required|integer|min:0']);
                Product::whereIn('id', $ids)->update([
                    'stock_quantity' => $request->bulk_stock,
                    'stock_status' => $request->bulk_stock > 0 ? 'in_stock' : 'out_of_stock'
                ]);
                $msg = 'Stock updated for selected products.';
                break;
            default:
                return back()->with('error', 'Invalid bulk action.');
        }

        return back()->with('success', $msg);
    }

    public function export(Request $request)
    {
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=soketplus_products_" . date('Y_m_d_H_i') . ".csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = [
            'ID', 'Name', 'SKU', 'Barcode', 'Price', 'Sale Price', 'Cost Price', 
            'Stock Quantity', 'Stock Status', 'Category ID', 'Brand ID', 
            'Is Active', 'Is Featured', 'Is Best Seller', 'Is New Arrival'
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            // Add BOM for Excel compatibility
            fputs($file, "\xEF\xBB\xBF");
            
            fputcsv($file, [
                'ID', 'Name', 'SKU', 'Barcode', 'Price', 'Sale Price', 'Cost Price', 
                'Stock Quantity', 'Stock Status', 'Category ID', 'Brand ID', 
                'Is Active', 'Is Featured', 'Is Best Seller', 'Is New Arrival'
            ]);

            Product::chunk(100, function ($products) use ($file) {
                foreach ($products as $p) {
                    fputcsv($file, [
                        $p->id,
                        $p->name,
                        $p->sku,
                        $p->barcode,
                        $p->price,
                        $p->sale_price,
                        $p->cost_price,
                        $p->stock_quantity,
                        $p->stock_status,
                        $p->category_id,
                        $p->brand_id,
                        $p->is_active ? '1' : '0',
                        $p->is_featured ? '1' : '0',
                        $p->is_best_seller ? '1' : '0',
                        $p->is_new_arrival ? '1' : '0',
                    ]);
                }
            });

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function showImport()
    {
        return view('admin.products.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $path = $request->file('file')->getRealPath();
        $file = fopen($path, 'r');
        $header = fgetcsv($file);

        if (!$header) {
            return back()->with('error', 'Invalid CSV file format.');
        }

        // Clean BOM if present in first header column
        $header[0] = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $header[0]);
        // Normalize headers
        $header = array_map(function($col) { return trim(strtolower($col)); }, $header);
        
        $importedCount = 0;
        $updatedCount = 0;
        $errors = [];
        $rowNumber = 1;

        while (($row = fgetcsv($file)) !== false) {
            $rowNumber++;
            
            // Skip empty rows
            if (empty(array_filter($row))) {
                continue;
            }

            if (count($header) !== count($row)) {
                $errors[] = [
                    'row' => $rowNumber,
                    'field' => 'Format',
                    'error' => 'Column count mismatch',
                    'suggested_fix' => 'Ensure row has same number of columns as header'
                ];
                continue; 
            }
            
            $data = array_combine($header, $row);

            // Required fields
            if (empty($data['sku'])) {
                $errors[] = [
                    'row' => $rowNumber,
                    'field' => 'SKU',
                    'error' => 'SKU is missing',
                    'suggested_fix' => 'Add a unique SKU'
                ];
                continue;
            }
            if (empty($data['name'])) {
                $errors[] = [
                    'row' => $rowNumber,
                    'field' => 'Name',
                    'error' => 'Product name is missing',
                    'suggested_fix' => 'Provide a valid product name'
                ];
                continue;
            }

            // Find category
            $category = null;
            if (!empty($data['category'])) {
                $category = Category::where('name', trim($data['category']))->first();
                if (!$category) {
                    $errors[] = [
                        'row' => $rowNumber,
                        'field' => 'Category',
                        'error' => "Category '{$data['category']}' not found",
                        'suggested_fix' => 'Ensure category exists in the system before importing'
                    ];
                    continue;
                }
            }

            // Find brand
            $brand = null;
            if (!empty($data['brand'])) {
                $brand = \App\Models\Brand::where('name', trim($data['brand']))->first();
                if (!$brand) {
                    $errors[] = [
                        'row' => $rowNumber,
                        'field' => 'Brand',
                        'error' => "Brand '{$data['brand']}' not found",
                        'suggested_fix' => 'Ensure brand exists or leave blank'
                    ];
                    continue;
                }
            }

            $product = Product::where('sku', trim($data['sku']))->first();
            
            $stockQty = isset($data['stock']) ? (int)$data['stock'] : 0;
            $status = strtolower(trim($data['status'] ?? ''));
            $isActive = in_array($status, ['active', '1', 'true', 'yes']);

            $payload = [
                'name' => trim($data['name']),
                'category_id' => $category ? $category->id : (Category::first() ? Category::first()->id : null),
                'brand_id' => $brand ? $brand->id : null,
                'price' => isset($data['price']) ? (float)$data['price'] : 0,
                'sale_price' => isset($data['sale price']) && $data['sale price'] !== '' ? (float)$data['sale price'] : null,
                'stock_quantity' => $stockQty,
                'stock_status' => $stockQty > 0 ? 'in_stock' : 'out_of_stock',
                'description' => $data['description'] ?? null,
                'short_description' => $data['short description'] ?? null,
                'weight' => isset($data['weight']) && $data['weight'] !== '' ? (float)$data['weight'] : null,
                'warranty' => in_array(strtolower(trim($data['warranty'] ?? '')), ['yes', '1', 'true']),
                'is_active' => $isActive,
            ];

            if ($product) {
                $product->update($payload);
                $updatedCount++;
            } else {
                $payload['sku'] = trim($data['sku']);
                $payload['slug'] = \Illuminate\Support\Str::slug($payload['name']) . '-' . \Illuminate\Support\Str::random(4);
                $payload['low_stock_threshold'] = 5; // default
                Product::create($payload);
                $importedCount++;
            }
        }

        fclose($file);

        if (count($errors) > 0) {
            return back()->with('import_errors', $errors)->with('success', "Processed with errors. {$importedCount} created, {$updatedCount} updated.");
        }

        return back()->with('success', "Import completed successfully: {$importedCount} created, {$updatedCount} updated.");
    }
}
