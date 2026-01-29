<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CategoryService;

class CategoryController extends Controller
{
    // Public read
    public function index()
    {
        return response()->json(CategoryService::all());
    }

    // Public read
    public function show($id)
    {
        $category = CategoryService::findOrFail($id);
        return response()->json($category);
    }

    // Admin only write (will be protected in routes)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:category_services,name',
            'description' => 'nullable|string',
            'slug' => 'required|string|unique:category_services,slug',
        ]);

        $category = CategoryService::create($validated);
        return response()->json($category, 201);
    }

    public function update(Request $request, $id)
    {
        $category = CategoryService::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'string|unique:category_services,name,'.$id,
            'description' => 'nullable|string',
            'slug' => 'string|unique:category_services,slug,'.$id,
        ]);

        $category->update($validated);
        return response()->json($category);
    }

    public function destroy($id)
    {
        $category = CategoryService::findOrFail($id);
        $category->delete();
        return response()->json(['message' => 'Catégorie supprimée.']);
    }
}
