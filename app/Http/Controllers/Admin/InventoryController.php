<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'primaryImage']);

        if ($request->filled('status')) {
            if ($request->status === 'out_of_stock') {
                $query->where('stock_quantity', '<=', 0);
            } elseif ($request->status === 'low_stock') {
                $query->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
                      ->where('stock_quantity', '>', 0);
            } elseif ($request->status === 'in_stock') {
                $query->whereColumn('stock_quantity', '>', 'low_stock_threshold');
            }
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        $products = $query->orderBy('stock_quantity', 'asc')->paginate(20)->withQueryString();

        $stats = [
            'total_skus' => Product::count(),
            'total_units' => Product::sum('stock_quantity'),
            'low_stock_count' => Product::whereColumn('stock_quantity', '<=', 'low_stock_threshold')->where('stock_quantity', '>', 0)->count(),
            'out_of_stock_count' => Product::where('stock_quantity', '<=', 0)->count(),
        ];

        $categories = Category::parentsOnly()->get();

        return view('admin.inventory.index', compact('products', 'stats', 'categories'));
    }

    public function adjust(Request $request, Product $product)
    {
        $validated = $request->validate([
            'adjustment_type' => 'required|in:purchase,sale,return,damage,manual,reserve',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
            'reference_number' => 'nullable|string',
        ]);

        $type = $validated['adjustment_type'];
        $qty = (int) $validated['quantity'];
        $currentPhysical = $product->stock_quantity;
        
        $newPhysical = $currentPhysical;
        $newReserved = $product->reserved_stock;
        $newDamaged = $product->damaged_stock;

        $movementQty = 0;

        switch ($type) {
            case 'purchase':
            case 'return':
            case 'manual':
                // Adding physical stock
                $newPhysical = $currentPhysical + $qty;
                $movementQty = $qty;
                break;
            case 'sale':
                // Deducting physical stock (and reserved stock if it was reserved? Assuming direct deduction here)
                $newPhysical = max(0, $currentPhysical - $qty);
                $movementQty = -$qty;
                break;
            case 'damage':
                // Move from physical to damaged
                $newPhysical = max(0, $currentPhysical - $qty);
                $newDamaged = $product->damaged_stock + $qty;
                $movementQty = -$qty;
                break;
            case 'reserve':
                // Reserve stock (doesn't change physical, just increments reserved)
                $newReserved = $product->reserved_stock + $qty;
                $movementQty = 0; // Physical stock didn't change, but availability did
                break;
        }

        // Create Movement Log
        $product->inventoryMovements()->create([
            'user_id' => \Illuminate\Support\Facades\Auth::guard('admin')->id(),
            'type' => $type,
            'quantity' => $movementQty,
            'previous_stock' => $currentPhysical,
            'new_stock' => $newPhysical,
            'reference_number' => $validated['reference_number'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        // Update Product
        $product->update([
            'stock_quantity' => $newPhysical,
            'reserved_stock' => $newReserved,
            'damaged_stock' => $newDamaged,
            'stock_status' => ($newPhysical - $newReserved) > 0 ? 'in_stock' : 'out_of_stock'
        ]);

        return back()->with('success', "Inventory updated. Available stock is now " . $product->available_stock . ".");
    }

    public function history(Product $product)
    {
        $movements = $product->inventoryMovements()->with(['admin', 'order'])->paginate(20);
        return view('admin.inventory.history', compact('product', 'movements'));
    }

    public function logs(Request $request)
    {
        $query = \App\Models\InventoryMovement::with(['product', 'admin', 'order'])->latest();

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('product', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        $logs = $query->paginate(20)->withQueryString();

        return view('admin.inventory.logs', compact('logs'));
    }
}
