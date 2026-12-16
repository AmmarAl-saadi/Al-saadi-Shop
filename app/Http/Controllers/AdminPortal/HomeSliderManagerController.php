<?php
namespace App\Http\Controllers\AdminPortal;

use App\Http\Controllers\Controller;
use App\Models\HomeSlider;
use Illuminate\Http\Request;

class HomeSliderManagerController extends Controller
{
    public function index()
    {
        try {
            $sliders = HomeSlider::latest()->paginate(20);
            return view('admin.home_slider.index', compact('sliders'));
        } catch (\Throwable $e) {
            return back()->with('error', 'Failed to load sliders: ' . $e->getMessage());
        }
    }

    public function create()
    {
        return view('admin.home_slider.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $slider = new HomeSlider();
        $slider->title = $request->title;
        $slider->url = $request->url ?? '/';
        $slider->status = 1;
        $slider->type = $request->type ?? 1; // 1 = Main Slider
        $slider->admin_id = auth()->id();
        $slider->source_type = 6; // URL type
        $slider->slug = \Illuminate\Support\Str::slug($request->title) . '-' . time();

        if ($request->hasFile('image')) {
            $imageName = 'slider_'.time().'.'.$request->image->extension();  
            $request->image->move(public_path('uploads'), $imageName);
            $slider->image = $imageName;
        }

        $slider->save();

        // Clear home cache
        \Illuminate\Support\Facades\Cache::forget('home');
        \Illuminate\Support\Facades\Cache::forget('homeen');
        \Illuminate\Support\Facades\Cache::forget('homear');
        \Illuminate\Support\Facades\Cache::forget('homefr');
        \Illuminate\Support\Facades\Cache::forget('homeenen');
        \Illuminate\Support\Facades\Cache::forget('home_hero');

        return redirect()->route('portal.home_slider')->with('success', 'Slider created successfully.');
    }

    public function edit($id)
    {
        $slider = HomeSlider::findOrFail($id);
        return view('admin.home_slider.edit', compact('slider'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $slider = HomeSlider::findOrFail($id);
        $slider->title = $request->title;
        $slider->url = $request->url ?? '/';
        $slider->type = $request->type ?? $slider->type;
        $slider->admin_id = auth()->id();
        $slider->source_type = 6; // URL type

        if ($request->hasFile('image')) {
            $imageName = 'slider_'.time().'.'.$request->image->extension();  
            $request->image->move(public_path('uploads'), $imageName);
            $slider->image = $imageName;
        }

        $slider->save();

        // Clear home cache
        \Illuminate\Support\Facades\Cache::forget('home');
        \Illuminate\Support\Facades\Cache::forget('homeen');
        \Illuminate\Support\Facades\Cache::forget('homear');
        \Illuminate\Support\Facades\Cache::forget('homefr');
        \Illuminate\Support\Facades\Cache::forget('homeenen');
        \Illuminate\Support\Facades\Cache::forget('home_hero');

        return redirect()->route('portal.home_slider')->with('success', 'Slider updated successfully.');
    }

    public function destroy($id)
    {
        $slider = HomeSlider::findOrFail($id);
        
        // Delete all related records first to avoid integrity constraint violations
        \Illuminate\Support\Facades\DB::table('home_slider_langs')->where('home_slider_id', $id)->delete();
        \Illuminate\Support\Facades\DB::table('home_slider_source_brands')->where('home_slider_id', $id)->delete();
        \Illuminate\Support\Facades\DB::table('home_slider_source_categories')->where('home_slider_id', $id)->delete();
        \Illuminate\Support\Facades\DB::table('home_slider_source_products')->where('home_slider_id', $id)->delete();
        
        $slider->delete();

        // Clear home cache
        \Illuminate\Support\Facades\Cache::forget('home');
        \Illuminate\Support\Facades\Cache::forget('homeen');
        \Illuminate\Support\Facades\Cache::forget('homear');
        \Illuminate\Support\Facades\Cache::forget('homefr');
        \Illuminate\Support\Facades\Cache::forget('homeenen');
        \Illuminate\Support\Facades\Cache::forget('home_hero');

        return redirect()->route('portal.home_slider')->with('success', 'Slider deleted successfully.');
    }
}
