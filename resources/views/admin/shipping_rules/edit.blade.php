@extends('admin.layout')

@section('breadcrumb', 'Edit Shipping Rule')

@section('content')
    <form action="{{ route('portal.shipping_rules.update', $shippingRule->id) }}" method="POST">
        @csrf

        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-black text-gray-900">Edit Shipping Rule</h2>
                <p class="text-sm text-gray-400 mt-1">Update shipping pricing and delivery details.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('portal.shipping_rules') }}" class="px-5 py-2.5 bg-white border border-gray-200 text-gray-600 text-xs font-black uppercase tracking-widest rounded-xl hover:bg-gray-50 transition-all">Cancel</a>
                <button type="submit" class="px-5 py-2.5 bg-[#66001F] text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-blue-700 transition-all">Update</button>
            </div>
        </div>

        <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm space-y-8">
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Title</label>
                <input type="text" name="title" value="{{ old('title', $shippingRule->title) }}" required class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all text-sm font-semibold">
            </div>

            <label class="flex items-center gap-3 text-sm font-semibold text-gray-700">
                <input type="checkbox" name="single_price" value="1" class="w-4 h-4 rounded border-gray-300" {{ old('single_price', $shippingRule->single_price) ? 'checked' : '' }}>
                Single shipping price for an order
            </label>

            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-black uppercase text-gray-700">Shipping Places</h3>
                    <button type="button" id="add-shipping-place" class="px-4 py-2 bg-gray-900 text-white text-[10px] font-black uppercase tracking-widest rounded-lg hover:bg-black">Add Shipping Place</button>
                </div>

                @php
                    $places = old('shipping_places', $shippingRule->shipping_places->map(function ($place) {
                        return [
                            'id' => $place->id,
                            'country' => $place->country,
                            'state' => $place->state,
                            'price' => $place->price,
                            'day_needed' => $place->day_needed,
                        ];
                    })->toArray());

                    if (empty($places)) {
                        $places = [[
                            'country' => 'Jordan',
                            'state' => '',
                            'price' => '',
                            'day_needed' => ''
                        ]];
                    }
                @endphp

                <div id="shipping-places" class="space-y-4">
                    @foreach($places as $index => $place)
                        <div class="shipping-place-row grid grid-cols-1 md:grid-cols-6 gap-4 p-4 bg-gray-50 rounded-xl border border-gray-100">
                            @if(!empty($place['id']))
                                <input type="hidden" name="shipping_places[{{ $index }}][id]" value="{{ $place['id'] }}">
                            @endif
                            <div class="md:col-span-2">
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Country</label>
                                <input type="text" name="shipping_places[{{ $index }}][country]" value="{{ $place['country'] ?? '' }}" required class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg text-sm font-semibold">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">State</label>
                                <input type="text" name="shipping_places[{{ $index }}][state]" value="{{ $place['state'] ?? '' }}" class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg text-sm font-semibold">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Price</label>
                                <input type="number" step="0.01" name="shipping_places[{{ $index }}][price]" value="{{ $place['price'] ?? '' }}" required class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg text-sm font-semibold">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Days Needed</label>
                                <input type="number" name="shipping_places[{{ $index }}][day_needed]" value="{{ $place['day_needed'] ?? '' }}" required class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg text-sm font-semibold">
                            </div>
                            <div class="md:col-span-6 text-right">
                                <button type="button" class="remove-shipping-place text-xs font-semibold text-red-500">Remove</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </form>

    <script>
        (function () {
            const placesContainer = document.getElementById('shipping-places');
            const addButton = document.getElementById('add-shipping-place');

            const buildRow = (index) => {
                const wrapper = document.createElement('div');
                wrapper.className = 'shipping-place-row grid grid-cols-1 md:grid-cols-6 gap-4 p-4 bg-gray-50 rounded-xl border border-gray-100';
                wrapper.innerHTML = `
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Country</label>
                        <input type="text" name="shipping_places[${index}][country]" value="Jordan" required class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">State</label>
                        <input type="text" name="shipping_places[${index}][state]" class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Price</label>
                        <input type="number" step="0.01" name="shipping_places[${index}][price]" required class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Days Needed</label>
                        <input type="number" name="shipping_places[${index}][day_needed]" required class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg text-sm font-semibold">
                    </div>
                    <div class="md:col-span-6 text-right">
                        <button type="button" class="remove-shipping-place text-xs font-semibold text-red-500">Remove</button>
                    </div>
                `;
                return wrapper;
            };

            addButton.addEventListener('click', () => {
                const index = placesContainer.querySelectorAll('.shipping-place-row').length;
                placesContainer.appendChild(buildRow(index));
            });

            document.addEventListener('click', (event) => {
                const removeButton = event.target.closest('.remove-shipping-place');
                if (!removeButton) {
                    return;
                }
                const rows = placesContainer.querySelectorAll('.shipping-place-row');
                const row = removeButton.closest('.shipping-place-row');
                if (rows.length <= 1) {
                    row.querySelectorAll('input').forEach((input) => {
                        if (input.type === 'checkbox') {
                            input.checked = false;
                        } else {
                            input.value = '';
                        }
                    });
                    return;
                }
                row.remove();
            });
        })();
    </script>
@endsection
