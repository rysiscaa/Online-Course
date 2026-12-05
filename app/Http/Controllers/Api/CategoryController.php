<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Menampilkan semua kategori
    public function index()
    {
        $categories = Category::with('courses')
            ->latest()
            ->paginate(10);

        return CategoryResource::collection($categories);
    }

    // Menambahkan kategori
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
            'description' => 'nullable|string|max:1000',
        ]);

        $category = Category::create($validated);

        return (new CategoryResource($category))
            ->response()
            ->setStatusCode(201);
    }

    // Menampilkan detail kategori
    public function show(Category $category)
    {
        $category->load('courses');

        return new CategoryResource($category);
    }

    // Mengubah kategori
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:100|unique:categories,name,' . $category->id,
            'description' => 'sometimes|nullable|string|max:1000',
        ]);

        $category->update($validated);

        return new CategoryResource($category);
    }

    // Menghapus kategori
    public function destroy(Category $category)
    {
        if ($category->courses()->exists()) {
            return response()->json([
                'message' => 'Kategori masih memiliki kursus dan tidak dapat dihapus.'
            ], 409);
        }

        $category->delete();

        return response()->noContent();
    }
}
