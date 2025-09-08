<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\Product;
use App\Models\Category;
use App\Models\Branch;
class ProductController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize("product.view");
        $products = Product::with('category')->orderByDesc('id')->paginate(10);
        return view("admin.product.index", compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $this->authorize("product.create");
        $categories = Category::orderBy('name')->get();
        $branches = Branch::orderBy('name')->get();
        return view('admin.product.create', compact('categories', 'branches'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $this->authorize("product.create");
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'unit' => 'required|string|max:16',
            'base_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'branch_prices' => 'nullable|array',
            'branch_prices.*.branch_id' => 'required_with:branch_prices|exists:branches,id',
            'branch_prices.*.price' => 'nullable|numeric|min:0',
        ]);

        $validated['is_active'] = (bool)($validated['is_active'] ?? true);
        $product = Product::create($validated);

        // sync branch prices
        if (!empty($validated['branch_prices'])) {
            $sync = [];
            foreach ($validated['branch_prices'] as $bp) {
                $sync[$bp['branch_id']] = [
                    'price' => $bp['price'] ?? null,
                    'is_active' => true,
                ];
            }
            $product->branches()->sync($sync);
        }

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        $this->authorize("product.edit");
        $product = Product::with('branches')->findOrFail($id);
        $categories = Category::orderBy('name')->get();
        $branches = Branch::orderBy('name')->get();
        return view('admin.product.edit', compact('product', 'categories', 'branches'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $this->authorize("product.edit");
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'unit' => 'required|string|max:16',
            'base_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'branch_prices' => 'nullable|array',
            'branch_prices.*.branch_id' => 'required_with:branch_prices|exists:branches,id',
            'branch_prices.*.price' => 'nullable|numeric|min:0',
        ]);

        $product = Product::findOrFail($id);
        $validated['is_active'] = (bool)($validated['is_active'] ?? false);
        $product->update($validated);

        $sync = [];
        if (!empty($validated['branch_prices'])) {
            foreach ($validated['branch_prices'] as $bp) {
                $sync[$bp['branch_id']] = [
                    'price' => $bp['price'] ?? null,
                    'is_active' => true,
                ];
            }
        }
        $product->branches()->sync($sync);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        $this->authorize("product.delete");
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus');
    }
}
