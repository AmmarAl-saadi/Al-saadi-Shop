<?php

namespace App\Http\Controllers\AdminPortal;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\AttributeValue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttributeManagerController extends Controller
{
    public function index()
    {
        try {
            $attributes = Attribute::with('values')->latest()->paginate(20);
            return view('admin.attributes.index', compact('attributes'));
        } catch (\Throwable $e) {
            return back()->with('error', 'Failed to load attributes: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
            ]);

            $attribute = new Attribute();
            $attribute->title = $request->title;
            $attribute->admin_id = auth('admin-session')->id() ?? 1;
            $attribute->save();

            return back()->with('success', 'Attribute created successfully.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function storeValue(Request $request)
    {
        try {
            $request->validate([
                'attribute_id' => 'required|exists:attributes,id',
                'title' => 'required|string|max:255',
            ]);

            $val = new AttributeValue();
            $val->attribute_id = $request->attribute_id;
            $val->title = $request->title;
            $val->admin_id = auth('admin-session')->id() ?? 1;
            $val->save();

            return back()->with('success', 'Value added successfully.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $attribute = Attribute::findOrFail($id);
            $attribute->delete();
            return back()->with('success', 'Attribute deleted.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function destroyValue($id)
    {
        try {
            $val = AttributeValue::findOrFail($id);
            $val->delete();
            return back()->with('success', 'Value deleted.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
