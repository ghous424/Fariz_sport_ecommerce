<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $query = Product::with(['category', 'images', 'variants'])->latest();

        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
        }

        $products = $query->paginate(15);
        return view('admin.products.index', compact('products', 'search'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:kategori_produk,id',
            'sku' => 'nullable|string|max:50|unique:produk,sku',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'weight' => 'required|numeric|min:0',
            'description' => 'required|string',
            'brand' => 'nullable|string|max:100',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $this->productData($request);
        $data['slug'] = Str::slug($request->name) . '-' . Str::random(5);

        $product = Product::create($data);

        // Upload images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $file) {
                $path = $file->store('products', 'public');
                ProductImage::create([
                    'produk_id' => $product->id,
                    'image_path' => $path,
                    'is_primary' => $index === 0
                ]);
            }
        }

        // Handle Variants
        if ($request->has('variants')) {
            foreach ($request->variants as $variant) {
                if (!empty($variant['name'])) {
                    ProductVariant::create(['produk_id' => $product->id] + $this->variantData($variant));
                }
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $product = Product::with(['category', 'images', 'variants'])->findOrFail($id);
        return view('admin.products.show', compact('product'));
    }

    public function edit(string $id)
    {
        $product = Product::with(['images', 'variants'])->findOrFail($id);
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:kategori_produk,id',
            'sku' => 'nullable|string|max:50|unique:produk,sku,' . $product->id,
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'weight' => 'required|numeric|min:0',
            'description' => 'required|string',
            'brand' => 'nullable|string|max:100',
        ]);

        $data = $this->productData($request);
        if ($product->name !== $request->name) {
            $data['slug'] = Str::slug($request->name) . '-' . Str::random(5);
        }

        $product->update($data);

        // Upload new images
        if ($request->hasFile('images')) {
            // Unset current primary if new primary will be uploaded
            $hasPrimary = $product->images()->where('is_primary', true)->exists();
            
            foreach ($request->file('images') as $index => $file) {
                $path = $file->store('products', 'public');
                ProductImage::create([
                    'produk_id' => $product->id,
                    'image_path' => $path,
                    'is_primary' => !$hasPrimary && $index === 0
                ]);
            }
        }

        // Handle Variants Update
        if ($request->has('variants')) {
            $existingVariantIds = [];
            foreach ($request->variants as $variantData) {
                if (!empty($variantData['name'])) {
                    if (!empty($variantData['id'])) {
                        // Update
                        $variant = ProductVariant::find($variantData['id']);
                        if ($variant && (int) $variant->produk_id === (int) $product->id) {
                            $variant->update($this->variantData($variantData));
                            $existingVariantIds[] = $variant->id;
                        }
                    } else {
                        // Create
                        $newVariant = ProductVariant::create(['produk_id' => $product->id] + $this->variantData($variantData));
                        $existingVariantIds[] = $newVariant->id;
                    }
                }
            }
            // Delete removed variants
            ProductVariant::where('produk_id', $product->id)
                ->whereNotIn('id', $existingVariantIds)
                ->delete();
        } else {
            // Delete all if no variants provided
            ProductVariant::where('produk_id', $product->id)->delete();
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        
        // Delete images from storage
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }
        
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function toggleActive(string $id)
    {
        $product = Product::findOrFail($id);
        $product->update(['is_active' => !$product->is_active]);
        return back()->with('success', 'Status produk diperbarui.');
    }

    public function toggleFeatured(string $id)
    {
        $product = Product::findOrFail($id);
        $product->update(['is_featured' => !$product->is_featured]);
        return back()->with('success', 'Status unggulan diperbarui.');
    }

    public function deleteImage(string $id, string $imageId)
    {
        $image = ProductImage::where('produk_id', $id)->findOrFail($imageId);
        Storage::disk('public')->delete($image->image_path);
        
        $wasPrimary = $image->is_primary;
        $image->delete();

        // If primary was deleted, set a new primary if there are other images
        if ($wasPrimary) {
            $newPrimary = ProductImage::where('produk_id', $id)->first();
            if ($newPrimary) {
                $newPrimary->update(['is_primary' => true]);
            }
        }

        return back()->with('success', 'Gambar berhasil dihapus.');
    }

    /** Petakan input form ke kolom tabel `produk`. */
    private function productData(Request $request): array
    {
        $data = [
            'kategori_produk_id' => $request->category_id,
            'name'               => $request->name,
            'description'        => $request->description,
            'price'              => $request->price,
            'sku'                => $request->sku,
            'weight'             => $request->weight,
            'stock'              => $request->stock,
            'brand'              => $request->brand,
            'is_active'          => $request->has('is_active'),
            'is_featured'        => $request->has('is_featured'),
        ];
        // Kolom opsional hanya diubah bila dikirim oleh form
        if ($request->has('short_description')) {
            $data['short_description'] = $request->short_description;
        }
        if ($request->has('sale_price')) {
            $data['sale_price'] = $request->filled('sale_price') ? $request->sale_price : null;
        }
        return $data;
    }

    /** Petakan input varian ke kolom tabel `varian_produk`. */
    private function variantData(array $variant): array
    {
        return [
            'name'           => $variant['name'],
            'attributes'     => ['label' => $variant['name']],
            'sku_suffix'     => $variant['sku'] ?? null,
            'price_modifier' => $variant['price_adjustment'] ?? 0,
            'stock'          => $variant['stock'] ?? 0,
        ];
    }
}
