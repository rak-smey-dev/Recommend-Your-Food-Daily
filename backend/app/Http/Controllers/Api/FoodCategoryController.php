<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FoodCategory;
use Illuminate\Http\Request;

class FoodCategoryController extends Controller
{
    // Display all food categories
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => FoodCategory::all()
        ]);
    }

    // Display one food category
    public function show($id)
    {
        $category = FoodCategory::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $category
        ]);
    }

    // Create a new category (Admin only)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:food_categories,name',
            'description' => 'nullable|string'
        ]);

        $category = FoodCategory::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Food category created successfully',
            'data' => $category
        ], 201);
    }

    // Update category (Admin only)
    public function update(Request $request, $id)
    {
        $category = FoodCategory::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255|unique:food_categories,name,' . $id,
            'description' => 'nullable|string'
        ]);

        $category->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Food category updated successfully',
            'data' => $category
        ]);
    }

    // Delete category (Admin only)
    public function destroy($id)
    {
        $category = FoodCategory::findOrFail($id);

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Food category deleted successfully'
        ]);
    }
}
