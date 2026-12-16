<?php

namespace App\Http\Controllers\AdminPortal;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\BrandLang;
use App\Models\Product;
use App\Models\Helper\FileHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BrandManagerController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Brand::latest();

            if ($request->filled('search')) {
                $search = $request->input('search');
                $query->where(function($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('slug', 'like', "%{$search}%");
                });
            }

            $brands = $query->paginate(20);
            return view('admin.brands.index', compact('brands'));
        } catch (\Throwable $e) {
            return back()->with('error', 'Failed to load brands: ' . $e->getMessage());
        }
    }

    public function suggest(Request $request)
    {
        $search = $request->input('search');
        if (empty($search)) {
            return response()->json([]);
        }

        $brands = Brand::where('title', 'like', "%{$search}%")
            ->orWhere('slug', 'like', "%{$search}%")
            ->limit(10)
            ->get(['id', 'title', 'image']);

        return response()->json($brands);
    }

    public function create()
    {
        return view('admin.brands.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'slug' => 'nullable|unique:brands,slug',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        try {
            DB::beginTransaction();

            $brand = new Brand();
            $brand->title = $request->title;
            $brand->slug = $request->slug ?: Str::slug($request->title);
            $brand->status = $request->status ?? 1;
            $brand->featured = $request->featured ?? 0;
            $brand->admin_id = auth('admin-session')->id() ?? 1;

            if ($request->hasFile('image')) {
                $upload = FileHelper::uploadImage($request->file('image'), 'brand');
                $brand->image = $upload['name'];
            }

            $brand->save();

            // Also create entry in brand_langs for the default language (en)
            BrandLang::updateOrCreate(
                ['brand_id' => $brand->id, 'lang' => 'en'],
                ['title' => $brand->title]
            );

            DB::commit();

            Artisan::call('cache:clear');

            if ($request->has('save_and_edit')) {
                return redirect()->route('portal.brands.edit', $brand->id)->with('success', 'Brand created successfully!');
            }

            return redirect()->route('portal.brands')->with('success', 'Brand created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $brand = Brand::findOrFail($id);
        return view('admin.brands.edit', compact('brand'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|max:255',
            'slug' => 'nullable|unique:brands,slug,' . $id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        try {
            DB::beginTransaction();

            $brand = Brand::findOrFail($id);
            $brand->title = $request->title;
            $brand->slug = $request->slug ?: Str::slug($request->title);
            $brand->status = $request->status;
            $brand->featured = $request->featured;
            $brand->admin_id = auth('admin-session')->id() ?? 1;

            if ($request->hasFile('image')) {
                if ($brand->image) {
                    FileHelper::deleteFile($brand->image);
                }
                $upload = FileHelper::uploadImage($request->file('image'), 'brand');
                $brand->image = $upload['name'];
            }

            $brand->save();

            // Keep brand_langs in sync
            BrandLang::updateOrCreate(
                ['brand_id' => $brand->id, 'lang' => 'en'],
                ['title' => $brand->title]
            );

            DB::commit();

            Artisan::call('cache:clear');

            if ($request->has('save_and_edit')) {
                return back()->with('success', 'Brand updated successfully!');
            }

            $queryParameters = $request->query();
            return redirect()->to(route('portal.brands', $queryParameters) . '#brand-' . $brand->id)->with('success', 'Brand updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $brand = Brand::findOrFail($id);

            // Check if brand is used in products
            $productCount = Product::where('brand_id', $id)->count();
            if ($productCount > 0) {
                return back()->with('error', "Cannot delete brand. It is currently associated with $productCount product(s). Please reassign the products to another brand first.");
            }

            DB::beginTransaction();

            // Delete brand languages first to avoid foreign key constraints
            BrandLang::where('brand_id', $id)->delete();

            // Delete brand image
            if ($brand->image) {
                FileHelper::deleteFile($brand->image);
            }

            // Delete the brand itself
            $brand->delete();

            DB::commit();

            Artisan::call('cache:clear');
            return redirect()->route('portal.brands')->with('success', 'Brand deleted successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
