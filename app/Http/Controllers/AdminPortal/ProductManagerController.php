<?php

namespace App\Http\Controllers\AdminPortal;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\InventoryAttribute;
use App\Models\OrderedProduct;
use App\Models\Product;
use App\Models\UpdatedInventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductManagerController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('tags', 'like', "%{$search}%")
                  ->orWhereHas('category', function($catQ) use ($search) {
                      $catQ->where('title', 'like', "%{$search}%");
                  });
            });
        }

        $products = $query->paginate(20);
        return view('admin.products.index', compact('products'));
    }

    public function suggest(Request $request)
    {
        $search = $request->input('search');
        if (empty($search)) {
            return response()->json([]);
        }

        $products = Product::where('title', 'like', "%{$search}%")
            ->orWhere('slug', 'like', "%{$search}%")
            ->orWhere('tags', 'like', "%{$search}%")
            ->limit(10)
            ->get(['id', 'title', 'image']);

        return response()->json($products);
    }

    public function create()
    {
        try {
            $categories = \App\Models\Category::all();
            $brands = \App\Models\Brand::where('title', '!=', '')->whereNotNull('title')->orderBy('title', 'asc')->get();
            $tax_rules = \App\Models\TaxRules::all();
            $shipping_rules = \App\Models\ShippingRule::all();
            $bundle_deals = \App\Models\BundleDeal::all();
            $product_collections = \App\Models\ProductCollection::all();
            $attributes = \App\Models\Attribute::with('values')->get();

            return view('admin.products.create', compact(
                'categories', 'brands', 'tax_rules', 'shipping_rules', 
                'bundle_deals', 'product_collections', 'attributes'
            ));
        } catch (\Throwable $e) {
            return back()->with('error', 'Failed to load form data: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'selling' => 'nullable|numeric',
                'price_text' => 'nullable|string|max:255',
                'category_id' => 'required|exists:categories,id',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ]);

            $product = new Product();
            $product->title = $request->title;
            $product->slug = $request->slug ? \Illuminate\Support\Str::slug($request->slug) : \Illuminate\Support\Str::slug($request->title);
            
            // Pricing
            $product->purchased = $request->purchased ?? 0;
            $product->selling = $request->selling !== null && $request->selling !== '' ? $request->selling : 0;
            $product->price_text = $request->filled('price_text') ? trim($request->price_text) : null;
            $product->offered = $request->offered ?? 0;
            
            // Basic Info
            $product->unit = $request->unit;
            $product->badge = $request->badge;
            $product->status = $request->status ?? 1;
            $product->admin_id = Auth::guard('admin-session')->id();

            // Description
            $product->overview = $request->overview;
            $product->description = $request->description;
            
            // Rules & Relations
            $product->category_id = $request->category_id;
            $product->brand_id = $request->brand_id ?: null;
            $product->tax_rule_id = $request->tax_rule_id ?: null;
            $product->shipping_rule_id = $request->shipping_rule_id ?: null;
            $product->bundle_deal_id = $request->bundle_deal_id ?: null;
            
            // Features
            $product->refundable = $request->refundable ?? 1;
            $product->warranty = $request->warranty ?? 0;
            $product->tags = $request->tags;

            // SEO
            $product->meta_title = $request->meta_title;
            $product->meta_keywords = $request->meta_keywords;
            $product->meta_description = $request->meta_description;

            // Image Upload
            if ($request->hasFile('image')) {
                $upload = \App\Models\Helper\FileHelper::uploadImage($request->file('image'), 'product');
                $product->image = $upload['name'];
            }

            $product->save();

            // 1. Create Primary Product Category entry
            \App\Models\ProductCategory::create([
                'product_id' => $product->id,
                'category_id' => $product->category_id,
                'primary' => 1
            ]);

            // 2. Handle Variants & Inventory
            $this->saveProductVariants($product, $request);

            // 3. Handle Gallery Images
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $upload = \App\Models\Helper\FileHelper::uploadImage($image, 'product');
                    
                    \App\Models\ProductImage::create([
                        'product_id' => $product->id,
                        'image' => $upload['name'],
                        'admin_id' => Auth::guard('admin-session')->id()
                    ]);
                }
            }

            \Illuminate\Support\Facades\Artisan::call('cache:clear');

            return redirect()->route('portal.products')->with('success', '✅ Product "' . $product->title . '" and gallery created successfully!');

        } catch (\Throwable $e) {
            return back()->withInput()->with('error', '❌ Error creating product: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $product = Product::with(['variants.inventory_attributes', 'product_images'])->findOrFail($id);
            $categories = \App\Models\Category::all();
            $brands = \App\Models\Brand::where('title', '!=', '')->whereNotNull('title')->orderBy('title', 'asc')->get();
            $tax_rules = \App\Models\TaxRules::all();
            $shipping_rules = \App\Models\ShippingRule::all();
            $bundle_deals = \App\Models\BundleDeal::all();
            $product_collections = \App\Models\ProductCollection::all();
            $attributes = \App\Models\Attribute::with('values')->get();

            return view('admin.products.edit', compact(
                'product', 'categories', 'brands', 'tax_rules', 'shipping_rules', 
                'bundle_deals', 'product_collections', 'attributes'
            ));
        } catch (\Throwable $e) {
            return redirect()->route('portal.products')->with('error', 'Failed to load product: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $product = Product::findOrFail($id);

            $request->validate([
                'title' => 'required|string|max:255',
                'selling' => 'nullable|numeric',
                'price_text' => 'nullable|string|max:255',
                'category_id' => 'required|exists:categories,id',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'images' => 'nullable|array',
                'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ]);

            $product->title = $request->title;
            if ($request->slug) {
                $product->slug = \Illuminate\Support\Str::slug($request->slug);
            }
            
            // Pricing
            $product->purchased = $request->purchased ?? 0;
            $product->selling = $request->selling !== null && $request->selling !== '' ? $request->selling : 0;
            $product->price_text = $request->filled('price_text') ? trim($request->price_text) : null;
            $product->offered = $request->offered ?? 0;
            
            // Basic Info
            $product->unit = $request->unit;
            $product->badge = $request->badge;
            $product->status = $request->status ?? 1;

            // Description
            $product->overview = $request->overview;
            $product->description = $request->description;
            
            // Rules & Relations
            $product->category_id = $request->category_id;
            $product->brand_id = $request->brand_id ?: null;
            $product->tax_rule_id = $request->tax_rule_id ?: null;
            $product->shipping_rule_id = $request->shipping_rule_id ?: null;
            $product->bundle_deal_id = $request->bundle_deal_id ?: null;
            
            // Features
            $product->refundable = $request->refundable ?? 1;
            $product->warranty = $request->warranty ?? 0;
            $product->tags = $request->tags;

            // SEO
            $product->meta_title = $request->meta_title;
            $product->meta_keywords = $request->meta_keywords;
            $product->meta_description = $request->meta_description;

            // Image Upload
            if ($request->hasFile('image')) {
                $upload = \App\Models\Helper\FileHelper::uploadImage($request->file('image'), 'product');
                $product->image = $upload['name'];
            }

            $product->save();

            // Sync Primary ProductCategory
            \App\Models\ProductCategory::updateOrCreate(
                ['product_id' => $product->id, 'primary' => 1],
                ['category_id' => $product->category_id]
            );


            // Sync Variants & Inventory
            $this->saveProductVariants($product, $request);

            // Gallery images (same behavior as store — was missing here, so uploads on edit did nothing)
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    if (!$image || !$image->isValid()) {
                        continue;
                    }
                    $upload = \App\Models\Helper\FileHelper::uploadImage($image, 'product');

                    \App\Models\ProductImage::create([
                        'product_id' => $product->id,
                        'image' => $upload['name'],
                        'admin_id' => Auth::guard('admin-session')->id(),
                    ]);
                }
            }

            \Illuminate\Support\Facades\Artisan::call('cache:clear');

            $queryParameters = $request->query();
            return redirect()->to(route('portal.products', $queryParameters) . '#product-' . $product->id)->with('success', 'Product updated successfully.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Update failed: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $product = Product::findOrFail($id);

            // 1. Check if the product has any associated orders. If so, prevent deletion to maintain referential integrity.
            $hasOrders = \App\Models\OrderedProduct::where('product_id', $id)
                ->orWhereIn('inventory_id', function ($query) use ($id) {
                    $query->select('id')->from('updated_inventories')->where('product_id', $id);
                })->exists();

            if ($hasOrders) {
                return back()->with('error', 'Cannot delete product because it has associated orders. You can set its status to inactive instead.');
            }

            \Illuminate\Support\Facades\DB::beginTransaction();

            // 2. Delete Wishlists
            \App\Models\UserWishlist::where('product_id', $id)->delete();

            // 3. Delete Compare Lists
            \App\Models\CompareList::where('product_id', $id)->delete();

            // 4. Delete Carts
            \App\Models\Cart::where('product_id', $id)->delete();

            // 5. Delete Home Slider Source associations
            \App\Models\HomeSliderSourceProduct::where('product_id', $id)->delete();

            // 6. Delete Banner Source associations
            \App\Models\BannerSourceProduct::where('product_id', $id)->delete();

            // 7. Delete Flash Sale Product associations
            \App\Models\FlashSaleProduct::where('product_id', $id)->delete();

            // 8. Delete Product Collection associations
            \App\Models\CollectionWithProduct::where('product_id', $id)->delete();

            // 9. Delete Product Categories associations
            \App\Models\ProductCategory::where('product_id', $id)->delete();

            // 10. Delete Product Langs
            \App\Models\ProductLang::where('product_id', $id)->delete();

            // 11. Delete Review Images & Reviews
            $reviewIds = \App\Models\RatingReview::where('product_id', $id)->pluck('id')->all();
            if (!empty($reviewIds)) {
                $reviewImages = \App\Models\ReviewImage::whereIn('rating_review_id', $reviewIds)->get();
                foreach ($reviewImages as $rImg) {
                    $filePath = public_path('uploads' . DIRECTORY_SEPARATOR . $rImg->image);
                    if (file_exists($filePath)) {
                        @unlink($filePath);
                    }
                    $rImg->delete();
                }
                \App\Models\RatingReview::where('product_id', $id)->delete();
            }

            // 12. Delete Product Image Attributes & Gallery Images
            \App\Models\ProductImageAttribute::where('product_id', $id)->delete();
            
            $images = \App\Models\ProductImage::where('product_id', $id)->get();
            foreach ($images as $img) {
                $filePath = public_path('uploads' . DIRECTORY_SEPARATOR . $img->image);
                if (file_exists($filePath)) {
                    @unlink($filePath);
                }
                $img->delete();
            }

            // 13. Delete Legacy Inventory & Updated Inventory (with its attributes)
            if (\Illuminate\Support\Facades\Schema::hasTable('inventories')) {
                \App\Models\Inventory::where('product_id', $id)->delete();
            }

            $inventoryIds = \App\Models\UpdatedInventory::where('product_id', $id)->pluck('id')->all();
            if (!empty($inventoryIds)) {
                \App\Models\InventoryAttribute::whereIn('inventory_id', $inventoryIds)->delete();
                \App\Models\UpdatedInventory::where('product_id', $id)->delete();
            }

            // 14. Delete the product's primary physical image file
            if ($product->image) {
                $filePath = public_path('uploads' . DIRECTORY_SEPARATOR . $product->image);
                if (file_exists($filePath)) {
                    @unlink($filePath);
                }
            }

            // 15. Finally, delete the product itself
            $product->delete();

            \Illuminate\Support\Facades\DB::commit();

            \Illuminate\Support\Facades\Artisan::call('cache:clear');

            return redirect()->route('portal.products')->with('success', 'Product and all associated data deleted successfully.');
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return back()->with('error', 'Failed to delete product: ' . $e->getMessage());
        }
    }

    public function deleteImage($id)
    {
        try {
            $image = \App\Models\ProductImage::findOrFail($id);
            $productId = $image->product_id;
            
            // Delete file from disk
            $filePath = public_path('uploads' . DIRECTORY_SEPARATOR . $image->image);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            
            // Delete record from DB
            $image->delete();

            \Illuminate\Support\Facades\Artisan::call('cache:clear');
            
            return back()->with('success', 'Image deleted successfully.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Failed to delete image: ' . $e->getMessage());
        }
    }

    public function editorUpload(Request $request)
    {
        \Log::info('Editor upload request received', [
            'has_file' => $request->hasFile('file'),
            'all_input' => $request->all(),
            'headers' => $request->headers->all()
        ]);
        try {
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $filename = 'editor_'.time().'.'.$file->getClientOriginalExtension();
                
                // Use public_path consistently
                $publicPath = public_path('uploads');
                if (!file_exists($publicPath)) {
                    mkdir($publicPath, 0777, true);
                }

                $file->move($publicPath, $filename);
                
                // Verify file exists
                if (!file_exists($publicPath . DIRECTORY_SEPARATOR . $filename)) {
                    return response()->json(['error' => 'File was moved but could not be found at ' . $publicPath], 500);
                }
                
                // Use url() for absolute paths
                $url = url('/uploads/' . $filename);
                
                return response()->json([
                    'location' => $url,
                    'url' => $url,
                    'uploaded' => true
                ]);
            }
            return response()->json(['error' => 'No file uploaded'], 400);
        } catch (\Throwable $e) {
            return response()->json(['error' => 'Server Error: ' . $e->getMessage()], 500);
        }
    }
    private function saveProductVariants($product, $request)
    {
        $productId = $product->id;

        // Snapshot IDs before changes (needed to remove rows user deleted from the form).
        $inventoryIdsBefore = UpdatedInventory::where('product_id', $productId)->pluck('id')->all();

        $submittedExistingIds = [];
        if ($request->has('existing_variants') && is_array($request->existing_variants)) {
            foreach (array_keys($request->existing_variants) as $k) {
                $submittedExistingIds[] = (int) $k;
            }
        }

        // 1. Update existing stock rows in place — keeps the same inventory_id (carts & orders reference it).
        if ($request->has('existing_variants') && is_array($request->existing_variants)) {
            foreach ($request->existing_variants as $inventoryId => $vData) {
                $inventoryId = (int) $inventoryId;
                if ($inventoryId <= 0) {
                    continue;
                }
                $inventory = UpdatedInventory::where('product_id', $productId)
                    ->where('id', $inventoryId)
                    ->first();
                if (!$inventory) {
                    continue;
                }
                $inventory->fill([
                    'sku' => $vData['sku'] ?? $inventory->sku,
                    'price' => $vData['price'] ?? $product->selling,
                    'quantity' => isset($vData['quantity']) ? (int) $vData['quantity'] : $inventory->quantity,
                ]);
                $inventory->save();

                InventoryAttribute::where('inventory_id', $inventory->id)->delete();
                if (isset($vData['attributes']) && is_array($vData['attributes'])) {
                    foreach ($vData['attributes'] as $valId) {
                        if ($valId) {
                            InventoryAttribute::create([
                                'inventory_id' => $inventory->id,
                                'attribute_value_id' => $valId,
                            ]);
                        }
                    }
                }
            }
        }

        // 2. Create entirely new variants
        $createdNewIds = [];
        $newVariantsKey = $request->has('new_variants') ? 'new_variants' : 'variants';
        if ($request->has($newVariantsKey) && is_array($request->input($newVariantsKey))) {
            foreach ($request->input($newVariantsKey) as $vData) {
                $inventory = UpdatedInventory::create([
                    'product_id' => $productId,
                    'sku' => $vData['sku'] ?? 'SKU-'.$productId.'-'.uniqid(),
                    'price' => $vData['price'] ?? $product->selling,
                    'quantity' => $vData['quantity'] ?? 0,
                ]);
                $createdNewIds[] = $inventory->id;

                if (isset($vData['attributes']) && is_array($vData['attributes'])) {
                    foreach ($vData['attributes'] as $valId) {
                        if ($valId) {
                            InventoryAttribute::create([
                                'inventory_id' => $inventory->id,
                                'attribute_value_id' => $valId,
                            ]);
                        }
                    }
                }
            }
        }

        // 3. Remove variants no longer on the form — only when safe (no carts or order lines).
        $idsStillUsed = array_merge($submittedExistingIds, $createdNewIds);
        $idsToRemove = array_diff($inventoryIdsBefore, $idsStillUsed);
        foreach ($idsToRemove as $removeId) {
            if (Cart::where('inventory_id', $removeId)->exists()) {
                continue;
            }
            if (OrderedProduct::where('inventory_id', $removeId)->exists()) {
                continue;
            }
            InventoryAttribute::where('inventory_id', $removeId)->delete();
            UpdatedInventory::where('id', $removeId)->where('product_id', $productId)->delete();
        }

        // 4. Fallback: at least one inventory row when the product has no variants at all
        if (UpdatedInventory::where('product_id', $productId)->count() === 0) {
            UpdatedInventory::create([
                'product_id' => $productId,
                'sku' => $request->sku ?? 'SKU-'.$productId,
                'price' => $product->selling,
                'quantity' => $request->quantity ?? 0,
            ]);
        }
    }
}
