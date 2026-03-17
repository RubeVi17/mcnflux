<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductVariant;
use Inertia\Inertia;

class ProductVariantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $search = request()->input('search', '');
        $productVariants = ProductVariant::with('product')
            ->orderBy('id', 'desc')
            ->where('name', 'like', '%' . $search . '%')
            ->orWhere('sku', 'like', '%' . $search . '%')
            ->paginate(10)
            ->through(fn ($variant) => [
                'id' => $variant->id,
                'name' => $variant->name,
                'sku' => $variant->sku,
                'price' => $variant->price,
                'is_service' => $variant->is_service,
                'product' => [
                    'id' => $variant->product->id,
                    'name' => $variant->product->name,
                ],
            ]);
        return Inertia::render('Products/Index', [
            'products' => $productVariants,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        $limit = $request->input('limit', 50);

        $employees = ProductVariant::when($query, function ($builder) use ($query) {

            $builder->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                ->orWhere('sku', 'like', "%{$query}%");
            });

        })
        ->limit($limit)
        ->with('product')
        ->get();

        return response()->json(['productVariants' => $employees]);
    }

    public function searchParent(Request $request)
    {
        $query = $request->input('q');
        $limit = $request->input('limit', 50);

        $products = Product::when($query, function ($builder) use ($query) {

            $builder->where('name', 'like', "%{$query}%")
                ->orWhere('sat_name', 'like', "%{$query}%")
                ->orWhere('sat_code', 'like', "%{$query}%");

        })
        ->limit($limit)
        ->get();

        return response()->json(['products' => $products]);
    }
}
