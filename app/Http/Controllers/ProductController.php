<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\ProductResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    /**
     * GET /api/products
     */
    public function index(Request $request)
    {
        $cacheKey = 'products_' . md5(json_encode($request->all()));

        $products = Cache::remember($cacheKey, now()->addMinutes(5), function () use ($request) {
            $query = Product::with(['category','creator']);

            if ($search = $request->input('search')) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%")
                      ->orWhereHas('category', function ($cat) use ($search) {
                          $cat->where('name', 'like', "%{$search}%");
                      });
                });
            }

            if ($categoryId = $request->input('category_id')) {
                $query->where('category_id', $categoryId);
            }

            $sortBy = $request->input('sort_by', 'created_at');
            $sortOrder = $request->input('sort_order', 'desc');
            $allowedSorts = ['id', 'name', 'code', 'created_at', 'updated_at'];

            if (in_array($sortBy, $allowedSorts)) {
                $query->orderBy($sortBy, $sortOrder);
            }

            $perPage = (int) $request->input('per_page', 10);
            return $query->paginate($perPage)->appends($request->all());
        });

        return ProductResource::collection($products);
    }

    /**
     * POST /api/products
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'category_id' => 'required|exists:categories,id',
                'name'        => 'required|string|max:200',
                'code'        => 'required|string|max:50|unique:products,code',
                'is_active'   => 'nullable|boolean',
                'img'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            $validated['is_active'] = $validated['is_active'] ?? false;
            $validated['user_created_id'] = Auth::id();

            if ($request->hasFile('img')) {
                // simpan path relatif  (images/xxx.jpg)
                $path = $request->file('img')->store('images', 'public');
                $validated['img_url'] = $path;
            }

            $product = Product::create($validated);
            $product->load(['category','creator']);

            Cache::flush();

            return new ProductResource($product);

        } catch (ValidationException $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi gagal',
                'errors'  => $e->errors()
            ], 422);
        }
    }

    /**
     * GET /api/products/{id}
     */
    public function show($id)
    {
        $cacheKey = "product_{$id}";
        $product = Cache::remember($cacheKey, now()->addMinutes(5), function () use ($id) {
            return Product::with(['category','creator'])->findOrFail($id);
        });

        return new ProductResource($product);
    }

    /**
     * PUT /api/products/{id}
     */
    public function update(Request $request, $id)
    {
        try {
            $product = Product::findOrFail($id);

            $validated = $request->validate([
                'category_id' => 'sometimes|exists:categories,id',
                'name'        => 'sometimes|string|max:200',
                'code'        => 'sometimes|string|max:50|unique:products,code,' . $id,
                'is_active'   => 'nullable|boolean',
                'img'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            if ($request->hasFile('img')) {
                if ($product->img_url) {
                    Storage::disk('public')->delete($product->img_url);
                }

                $path = $request->file('img')->store('images', 'public');
                $validated['img_url'] = $path;
            }

            $validated['user_updated_id'] = Auth::id();

            $product->update($validated);
            $product->load(['category','creator']);

            Cache::flush();

            return new ProductResource($product);

        } catch (ValidationException $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi gagal',
                'errors'  => $e->errors()
            ], 422);
        }
    }

    /**
     * DELETE /api/products/{id}
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->img_url) {
            Storage::disk('public')->delete($product->img_url);
        }

        $product->delete();
        Cache::flush();

        return response()->json([
            'status'  => 'success',
            'message' => 'Produk berhasil dihapus'
        ]);
    }
}
