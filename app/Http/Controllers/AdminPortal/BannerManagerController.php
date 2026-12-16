<?php

namespace App\Http\Controllers\AdminPortal;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;

class BannerManagerController extends Controller
{
    public function index()
    {
        try {
            $banners = \App\Models\Banner::latest()->paginate(20);
            return view('admin.banners.index', compact('banners'));
        } catch (\Throwable $e) {
            return back()->with('error', 'Failed to load banners: ' . $e->getMessage());
        }
    }

    public function create()
    {
        return view('admin.banners.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        $banner = new Banner();
        $banner->title = $request->title;
        $banner->url = $request->url ?? '/';
        $banner->status = 1;
        $banner->type = $request->type ?? 1;

        if ($request->hasFile('image')) {
            $imageName = 'banner_'.time().'.'.$request->image->extension();  
            $request->image->move(public_path('uploads'), $imageName);
            $banner->image = $imageName;
        }

        $banner->save();

        return redirect()->route('portal.banners')->with('success', 'Banner created successfully.');
    }

    public function edit($id)
    {
        $banner = Banner::findOrFail($id);
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $banner = Banner::findOrFail($id);
        $banner->title = $request->title;
        $banner->url = $request->url ?? '/';
        $banner->type = $request->type ?? $banner->type;

        if ($request->hasFile('image')) {
            $imageName = 'banner_'.time().'.'.$request->image->extension();  
            $request->image->move(public_path('uploads'), $imageName);
            $banner->image = $imageName;
        }

        $banner->save();

        return redirect()->route('portal.banners')->with('success', 'Banner updated successfully.');
    }

    public function destroy($id)
    {
        $banner = Banner::findOrFail($id);
        $banner->delete();
        return redirect()->route('portal.banners')->with('success', 'Banner deleted successfully.');
    }
}
