<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use App\Models\Categories;
use Illuminate\Http\Request;

class CategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $category = Categories::get()->map(function ($category) {
            return [
                'id' => $category->id,
                'name' => $category->name,
                'image' => $category->image ? url('storage/' . $category->image) : null,
                'description' => $category->description,
            ];
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Category Fetched successfully',
            'data' => $category
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // $validation = $request->validate([
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:30',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'max:70',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $validated = $validator->validated();

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('category', 'public');
            $validated['image'] = $path;
        }

        $category = Categories::create($validated);
        return response()->json([
            'status' => 'success',
            'message' => 'Category created successfully',
            'data' => $category
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $category = Categories::find($id);
        if (!$category) {
            return "NO Category Found";
        }
        return $category;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Categories $category)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:30',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'nullable|max:70',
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

            if ($category->image && file_exists(storage_path('app/public/' . $category->image))) {
                unlink(storage_path('app/public/' . $category->image));
            }

            $path = $request->file('image')->store('category', 'public');
            $data['image'] = $path;
        }

        $category->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Category updated successfully',
            'data' => $category
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $category =  Categories::find($id);
        if (!$category) {
            return "Category Not Found";
        }
        if ($category->image && file_exists(storage_path('app/public/' . $category->image))) {
            unlink(storage_path('app/public/' . $category->image));
        }
        $category->delete();
        return [$category, 'message' => 'this category has been deleted'];
    }
}
