<?php

namespace App\Http\Controllers\AdminPortal;

use App\Http\Controllers\Controller;
use App\Models\OrderedProduct;
use App\Models\Product;
use App\Models\ShippingPlace;
use App\Models\ShippingRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShippingRuleManagerController extends Controller
{
    public function index()
    {
        $rules = ShippingRule::withCount('shipping_places')->orderByDesc('id')->paginate(20);

        return view('admin.shipping_rules.index', compact('rules'));
    }

    public function create()
    {
        return view('admin.shipping_rules.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateRequest($request);

        $rule = ShippingRule::create([
            'title' => $data['title'],
            'single_price' => $request->boolean('single_price'),
            'admin_id' => Auth::guard('admin-session')->id(),
        ]);

        $this->syncPlaces($rule, $data['shipping_places']);

        return redirect()->route('portal.shipping_rules')->with('success', 'Shipping rule created successfully.');
    }

    public function edit($id)
    {
        $shippingRule = ShippingRule::with('shipping_places')->findOrFail($id);

        return view('admin.shipping_rules.edit', compact('shippingRule'));
    }

    public function update(Request $request, $id)
    {
        $shippingRule = ShippingRule::with('shipping_places')->findOrFail($id);
        $data = $this->validateRequest($request);

        $shippingRule->update([
            'title' => $data['title'],
            'single_price' => $request->boolean('single_price'),
        ]);

        $this->syncPlaces($shippingRule, $data['shipping_places'], true);

        return redirect()->route('portal.shipping_rules')->with('success', 'Shipping rule updated successfully.');
    }

    public function destroy($id)
    {
        $shippingRule = ShippingRule::with('shipping_places')->findOrFail($id);

        if (Product::where('shipping_rule_id', $shippingRule->id)->exists()) {
            return back()->with('error', 'This shipping rule is used by products and cannot be deleted.');
        }

        ShippingPlace::where('shipping_rule_id', $shippingRule->id)->delete();
        $shippingRule->delete();

        return back()->with('success', 'Shipping rule deleted successfully.');
    }

    private function validateRequest(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'single_price' => 'nullable|boolean',
            'shipping_places' => 'required|array|min:1',
            'shipping_places.*.id' => 'nullable|integer',
            'shipping_places.*.country' => 'required|string|max:255',
            'shipping_places.*.state' => 'nullable|string|max:255',
            'shipping_places.*.price' => 'required|numeric',
            'shipping_places.*.day_needed' => 'required|integer|min:0',
        ]);
    }

    private function syncPlaces(ShippingRule $shippingRule, array $places, bool $deleteMissing = false): void
    {
        $existingIds = $shippingRule->shipping_places->pluck('id')->all();
        $submittedIds = [];

        foreach ($places as $place) {
            $placeData = [
                'country' => $place['country'],
                'state' => $place['state'] ?? null,
                'price' => $place['price'],
                'day_needed' => $place['day_needed'],
                'pickup_point' => 0,
                'pickup_price' => 0,
            ];

            if (!empty($place['id'])) {
                $submittedIds[] = (int) $place['id'];
                ShippingPlace::where('id', $place['id'])
                    ->where('shipping_rule_id', $shippingRule->id)
                    ->update($placeData);
                continue;
            }

            ShippingPlace::create(array_merge($placeData, [
                'shipping_rule_id' => $shippingRule->id,
                'admin_id' => Auth::guard('admin-session')->id(),
            ]));
        }

        if ($deleteMissing) {
            $idsToDelete = array_diff($existingIds, $submittedIds);
            foreach ($idsToDelete as $placeId) {
                if (OrderedProduct::where('shipping_place_id', $placeId)->exists()) {
                    continue;
                }
                ShippingPlace::where('id', $placeId)->delete();
            }
        }
    }
}
