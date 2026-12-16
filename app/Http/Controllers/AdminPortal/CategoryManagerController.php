<?php

namespace App\Http\Controllers\AdminPortal;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Helper\FileHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryManagerController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::withCount('product_categories');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $categories = $query->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function suggest(Request $request)
    {
        $search = $request->input('search');
        if (empty($search)) {
            return response()->json([]);
        }

        $categories = Category::where('title', 'like', "%{$search}%")
            ->orWhere('slug', 'like', "%{$search}%")
            ->limit(10)
            ->get(['id', 'title', 'image']);

        return response()->json($categories);
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.categories.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'parent' => 'nullable|integer',
        ]);

        $category = new Category();
        $category->title = $request->title;
        $category->slug = $request->slug;
        $category->status = $request->status ?? 1;
        $category->parent = $request->parent;
        $category->meta_title = $request->meta_title;
        $category->meta_description = $request->meta_description;
        $category->meta_keywords = $request->meta_keywords;
        $category->in_footer = $request->in_footer ?? 0;
        $category->featured = $request->featured ?? 0;
        $category->admin_id = auth('admin-session')->id() ?? 1; // Set the admin ID

        if ($request->hasFile('image')) {
            $upload = FileHelper::uploadImage($request->file('image'), 'category');
            $category->image = $upload['name'];
        }

        $category->save();
        \Illuminate\Support\Facades\Artisan::call('cache:clear');

        if ($request->has('save_and_edit')) {
            return redirect()->route('portal.categories.edit', $category->id)->with('success', 'Category created successfully.');
        }

        return redirect()->route('portal.categories')->with('success', 'Category created successfully.');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        $categories = Category::where('id', '!=', $id)->get();
        return view('admin.categories.edit', compact('category', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,'.$id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'parent' => 'nullable|integer',
        ]);

        $category->title = $request->title;
        $category->slug = $request->slug;
        $category->status = $request->status;
        $category->parent = $request->parent;
        $category->meta_title = $request->meta_title;
        $category->meta_description = $request->meta_description;
        $category->meta_keywords = $request->meta_keywords;
        $category->in_footer = $request->in_footer;
        $category->featured = $request->featured;
        $category->admin_id = auth('admin-session')->id() ?? $category->admin_id; // Update admin ID if needed

        if ($request->hasFile('image')) {
            if ($category->image) {
                FileHelper::deleteFile($category->image);
            }
            $upload = FileHelper::uploadImage($request->file('image'), 'category');
            $category->image = $upload['name'];
        }

        $category->save();
        \Illuminate\Support\Facades\Artisan::call('cache:clear');

        if ($request->has('save_and_edit')) {
            return back()->with('success', 'Category updated successfully.');
        }

        $queryParameters = $request->query();
        return redirect()->to(route('portal.categories', $queryParameters) . '#category-' . $category->id)->with('success', 'Category updated successfully.');
    }

    public function destroy($id)
    {
        try {
            $category = Category::findOrFail($id);
            
            // Check if it has products
            if($category->product_categories()->count() > 0) {
                return back()->with('error', 'Cannot delete category that has products.');
            }
            
            $category->delete();
            \Illuminate\Support\Facades\Artisan::call('cache:clear');
            return redirect()->route('portal.categories')->with('success', 'Category deleted successfully.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Failed to delete category.');
        }
    }
}
