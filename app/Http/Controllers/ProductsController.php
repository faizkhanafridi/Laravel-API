<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // return Product::all();

        // Have done this in seperate ProductResource.php file  

        // Show all products with full category info
        // $products = Products::with('category')->get()->map(function ($product) {
        //     return [
        //         'id' => $product->id,
        //         'name' => $product->name,
        //         'description' => $product->description,
        //         'image' => $product->image ? url('storage/' . $product->image) : null,
        //         'price' => $product->price,
        //         'category_id' => $product->category_id,
        //         'category' => $product->category ? [
        //             'id' => $product->category->id,
        //             'name' => $product->category->name,
        //             'image' => url('storage/' . $product->category->image),
        //             'description' => $product->category->description,
        //         ] : null,
        //     ];
        // });

        // $products = Products::with("category")->paginate(10);
        $products = Products::with('category')->paginate(10);
        // return response()->json([
        //     'status' => 'success',
        //     'data' => ProductResource::collection($products)
        // ]);
        return ProductResource::collection($products);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // $validation = $request->validate([
        //     'name' => 'required|max:30',
        //     'description' => 'required|max:70',
        //     'image' => 'required|image|mimes:jpg,jpeg,png',
        //     'price' => 'required|max:20',
        //     'category_id' => 'required|exists:categories,id',
        // ]);
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:30',
            'description' => 'required|max:70',
            'image' => 'nullable|image|mimes:jpg,jpeg,png',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }
        $validated = $validator->validated();
        // saving into hash form
        try {

            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('products', 'public');
                $validated['image'] = $path;
            }
            $products = Products::create($validated);
        } catch (\Exception $e) {
            if (isset($path)) {
                Storage::disk('public')->delete($path);
            }
            throw $e;
        }

        // return $products;
        // main one return response()->json($products, 201);
        // return ['product' => $products];

        return response()->json([
            'status' => 'success',
            'message' => 'Products created successfully',
            'data' => $products
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $product = Products::with('category')->find($id);
        if ($product == null) {
            // return "Product Not Found";
            return response()->json(['message' => 'Product Not Found'], 404);
        }
        // return $product;
        return response()->json([
            'status' => 'success',
            'data' => new ProductResource($product)
        ]);
        // return ['product'=>$products];
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Products $product)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:30',
            'description' => 'required|max:70',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();

        //  HANDLE IMAGE UPDATE
        if ($request->hasFile('image')) {

            // delete old image if exists
            if ($product->image && file_exists(storage_path('app/public/' . $product->image))) {
                unlink(storage_path('app/public/' . $product->image));
            }

            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        $product->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Product updated successfully',
            'data' => new ProductResource($product->load('category'))
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = Products::find($id);
        if (!$product) {
            return response()->json(['message' => 'Not Found'], 404);
        }
        // delete old image if exists
        if ($product->image && file_exists(storage_path('app/public/' . $product->image))) {
            unlink(storage_path('app/public/' . $product->image));
        }

        $product->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Product deleted successfully'
        ]);
    }
}
