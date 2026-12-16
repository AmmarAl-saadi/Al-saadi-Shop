<?php

namespace App\Http\Controllers\AdminPortal;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SiteSettingsController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::first();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $settings = SiteSetting::first();
        
        $request->validate([
            'site_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);

        $settings->site_name = $request->site_name;
        $settings->phone = $request->phone;
        $settings->email = $request->email;

        if ($request->hasFile('header_logo')) {
            $imageName = 'logo_'.time().'.'.$request->header_logo->extension();  
            $request->header_logo->move(public_path('uploads'), $imageName);
            $settings->header_logo = $imageName;
        }

        $settings->save();

        return redirect()->back()->with('success', 'Site settings updated successfully.');
    }
}
