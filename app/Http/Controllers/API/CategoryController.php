<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * GET /api/categories
     */
    public function index()
    {
        // Cache daftar kategori selama 60 detik
        $categories = Cache::remember('categories', 60, function () {
            return Category::all();
        });

        return response()->json($categories);
    }

    /**
     * POST /api/categories
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category = Category::create($request->all());

        // Hapus cache 
        Cache::forget('categories');

        return response()->json($category, 201);
    }

    /**
     * PUT /api/categories/{id}
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category = Category::findOrFail($id);
        $category->update($request->all());

        // Hapus cache 
        Cache::forget('categories');

        return response()->json($category);
    }

    /**
     * DELETE /api/categories/{id}
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        // Hapus cache biar update data baru
        Cache::forget('categories');

        return response()->json(null, 204);
    }
}
