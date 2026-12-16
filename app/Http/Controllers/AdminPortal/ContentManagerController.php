<?php

namespace App\Http\Controllers\AdminPortal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SiteFeature;

class ContentManagerController extends Controller
{
    public function siteFeatures()
    {
        $features = SiteFeature::all();
        return view('admin.site_features.index', compact('features'));
    }

    public function editSiteFeature($id)
    {
        $feature = SiteFeature::findOrFail($id);
        return view('admin.site_features.edit', compact('feature'));
    }

    public function updateSiteFeature(Request $request, $id)
    {
        $feature = SiteFeature::findOrFail($id);

        $request->validate([
            'detail' => 'required',
            'url'    => 'nullable|string',
            'image'  => 'nullable|image|mimes:jpeg,png,gif,svg,webp|max:2048'
        ]);

        $feature->detail = $request->detail;
        $feature->url = $request->url;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $imageName);
            $feature->image = $imageName;
        }

        $feature->save();

        // Clear home page cache keys so changes show up in the frontend instantly
        \Illuminate\Support\Facades\Cache::forget('home');
        \Illuminate\Support\Facades\Cache::forget('homeen');
        \Illuminate\Support\Facades\Cache::forget('homear');
        \Illuminate\Support\Facades\Cache::forget('homefr');
        \Illuminate\Support\Facades\Cache::forget('homeenen');
        \Illuminate\Support\Facades\Cache::forget('homearar');
        \Illuminate\Support\Facades\Cache::forget('homefrfr');

        return redirect()->route('portal.site_features')->with('success', 'Site feature updated successfully.');
    }

    public function pages()
    {
        return view('admin.placeholder');
    }

    public function footerLinks()
    {
        return view('admin.placeholder');
    }

    public function headerLinks()
    {
        return view('admin.placeholder');
    }

    public function sitemap()
    {
        $path = base_path('sitemap.xml');
        $content = file_exists($path) ? file_get_contents($path) : '';
        return view('admin.sitemap.index', compact('content'));
    }

    public function updateSitemap(Request $request)
    {
        $request->validate([
            'content' => 'required|string'
        ]);

        $content = $request->content;

        file_put_contents(base_path('sitemap.xml'), $content);

        if (is_dir(base_path('frontend/public'))) {
            file_put_contents(base_path('frontend/public/sitemap.xml'), $content);
        }

        return redirect()->route('portal.sitemap')->with('success', 'Sitemap updated successfully.');
    }

    public function customScripts()
    {
        return view('admin.placeholder');
    }
}
