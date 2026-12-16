@extends('admin.layout')

@section('breadcrumb', 'Quotations / View & Reply')

@section('content')

<div class="mb-6 flex justify-between items-center">
    <a href="{{ route('portal.quotations') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-[#154992] transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
        Back to Quotations
    </a>
    <a href="{{ route('portal.quotations.download_pdf', $quotation->id) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-green-600 text-white text-sm font-bold rounded-xl hover:bg-green-700 transition-all shadow-md shadow-green-100">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
        Download PDF
    </a>
</div>

{{-- SESSION MESSAGES --}}
@if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl text-green-700 text-sm font-semibold flex items-center gap-3">
        <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"></path></svg>
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-700 text-sm font-semibold flex items-center gap-3">
        <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
        {{ session('error') }}
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- LEFT: QUOTATION DETAILS --}}
    <div class="lg:col-span-1 space-y-5">

        {{-- STATUS BADGE --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-black text-gray-900 uppercase text-xs tracking-widest">Request Status</h3>
                @if($quotation->viewed == 0)
                    <span class="text-[10px] font-black uppercase px-3 py-1.5 rounded-full bg-orange-100 text-orange-600">● NEW</span>
                @elseif($quotation->viewed == 2)
                    <span class="text-[10px] font-black uppercase px-3 py-1.5 rounded-full bg-green-100 text-green-600">✓ REPLIED</span>
                @else
                    <span class="text-[10px] font-black uppercase px-3 py-1.5 rounded-full bg-gray-100 text-gray-500">👁 VIEWED</span>
                @endif
            </div>
            <div class="text-xs text-gray-400">
                Received: <span class="font-semibold text-gray-600">{{ $quotation->created_at->format('M d, Y - h:i A') }}</span>
            </div>
        </div>

        {{-- CUSTOMER INFO --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h3 class="font-black text-gray-900 uppercase text-xs tracking-widest mb-5">Customer Information</h3>
            <div class="space-y-4">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-[#154992]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Name</div>
                        <div class="font-bold text-gray-900 text-sm mt-0.5">{{ $quotation->name }}</div>
                    </div>
                </div>
                @if($quotation->company)
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 bg-purple-50 rounded-lg flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Company</div>
                        <div class="font-bold text-gray-900 text-sm mt-0.5">{{ $quotation->company }}</div>
                    </div>
                </div>
                @endif
                @if($quotation->email)
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 bg-green-50 rounded-lg flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Email</div>
                        <a href="mailto:{{ $quotation->email }}" class="font-bold text-[#154992] text-sm mt-0.5 hover:underline">{{ $quotation->email }}</a>
                    </div>
                </div>
                @endif
                @if($quotation->phone)
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 bg-orange-50 rounded-lg flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Phone</div>
                        <a href="tel:{{ $quotation->phone }}" class="font-bold text-gray-900 text-sm mt-0.5">{{ $quotation->phone }}</a>
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- PRODUCT INFO --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h3 class="font-black text-gray-900 uppercase text-xs tracking-widest mb-5">Products Requested</h3>
            
            @if($quotation->items)
                @php
                    $items = json_decode($quotation->items, true);
                @endphp
                <div class="space-y-3">
                    @foreach($items as $item)
                        <div class="bg-blue-50/50 border border-blue-100/50 rounded-xl p-3.5 space-y-1">
                            <div class="font-bold text-gray-900 text-xs">{{ $item['product_title'] }}</div>
                            @if(!empty($item['description']))
                                <div class="text-[11px] text-gray-600 bg-white/70 p-2 rounded-lg border border-gray-100 mt-1 mb-1.5 leading-relaxed whitespace-pre-line">{{ $item['description'] }}</div>
                            @endif
                            <div class="flex justify-between items-center text-[10px] text-gray-500">
                                <span>QTY: <strong>{{ $item['quantity'] }}</strong></span>
                                <span>UNIT: <strong>JD {{ number_format($item['product_price'], 2) }}</strong></span>
                                <span class="text-[#154992] font-extrabold">TOTAL: JD {{ number_format($item['total_price'], 2) }}</span>
                            </div>
                        </div>
                    @endforeach
                    <div class="bg-blue-50 rounded-xl p-4 mt-3">
                        <div class="flex justify-between items-center">
                            <span class="text-[#154992] font-black uppercase text-[10px] tracking-widest">Grand Total</span>
                            <span class="text-[#154992] font-black text-xl">JD {{ number_format((float)$quotation->total_price, 2) }}</span>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-blue-50 rounded-xl p-4 space-y-2">
                    <div class="font-bold text-gray-900 text-sm mb-2">{{ $quotation->product_title }}</div>
                    
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-gray-500 font-bold uppercase tracking-wider">Unit Price</span>
                        <span class="text-gray-900 font-black">{{ $quotation->product_price }}</span>
                    </div>

                    @if($quotation->quantity)
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-gray-500 font-bold uppercase tracking-wider">Quantity</span>
                        <span class="text-gray-900 font-black">{{ $quotation->quantity }}</span>
                    </div>
                    @endif

                    @if($quotation->total_price)
                    <div class="pt-2 border-t border-blue-100 flex justify-between items-center">
                        <span class="text-[#154992] font-black uppercase text-[10px] tracking-widest">Total Price</span>
                        <span class="text-[#154992] font-black text-xl">{{ $quotation->total_price }}</span>
                    </div>
                    @else
                        <div class="text-[#154992] font-black text-lg mt-2">{{ $quotation->product_price }}</div>
                    @endif
                </div>
            @endif
        </div>

        {{-- DANGER ZONE --}}
        <div class="bg-white rounded-2xl border border-red-100 shadow-sm p-6">
            <h3 class="font-black text-red-500 uppercase text-xs tracking-widest mb-3">Danger Zone</h3>
            <form action="{{ route('portal.quotations.delete', $quotation->id) }}" method="POST" onsubmit="return confirm('Permanently delete this quotation? This cannot be undone.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full px-4 py-2.5 bg-red-50 text-red-600 text-sm font-bold rounded-xl hover:bg-red-100 transition-all border border-red-200">
                    🗑 Delete This Quotation
                </button>
            </form>
        </div>

    </div>

    {{-- RIGHT: REPLY FORM --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-8 py-6 border-b border-gray-50 bg-gradient-to-r from-[#154992] to-blue-600">
                <h3 class="text-lg font-black text-white">Send Email Reply</h3>
                <p class="text-blue-200 text-sm mt-1">Compose and send your price quote directly to <strong class="text-white">{{ $quotation->email }}</strong></p>
            </div>
            <div class="p-8">
                <form action="{{ route('portal.quotations.reply', $quotation->id) }}" method="POST" id="reply-form">
                    @csrf

                    {{-- TO FIELD (READONLY) --}}
                    <div class="mb-5">
                        <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">To</label>
                        <div class="flex items-center gap-3 px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl">
                            <div class="w-8 h-8 bg-[#154992] rounded-full flex items-center justify-center text-white font-black text-sm shrink-0">
                                {{ strtoupper(substr($quotation->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="font-bold text-gray-900 text-sm">{{ $quotation->name }}</div>
                                <div class="text-xs text-gray-500">{{ $quotation->email }}</div>
                            </div>
                        </div>
                    </div>

                    {{-- SUBJECT --}}
                    <div class="mb-5">
                        <label for="subject" class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Subject *</label>
                        <input
                            type="text"
                            id="subject"
                            name="subject"
                            value="{{ old('subject', 'Price Quotation for: ' . $quotation->product_title) }}"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-200 focus:border-[#154992] transition-all font-semibold"
                            required>
                        @error('subject') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- QUICK TEMPLATES --}}
                    <div class="mb-4">
                        <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Quick Templates</label>
                        <div class="flex flex-wrap gap-2">
                            <button type="button" onclick="applyTemplate('standard')" class="px-3 py-1.5 bg-blue-50 text-[#154992] text-xs font-bold rounded-lg hover:bg-blue-100 transition-all border border-blue-200">📄 Standard Quote</button>
                            <button type="button" onclick="applyTemplate('discount')" class="px-3 py-1.5 bg-green-50 text-green-600 text-xs font-bold rounded-lg hover:bg-green-100 transition-all border border-green-200">🏷 Special Offer</button>
                            <button type="button" onclick="applyTemplate('inquiry')" class="px-3 py-1.5 bg-orange-50 text-orange-600 text-xs font-bold rounded-lg hover:bg-orange-100 transition-all border border-orange-200">❓ Need More Info</button>
                            <button type="button" onclick="applyTemplate('unavailable')" class="px-3 py-1.5 bg-gray-50 text-gray-600 text-xs font-bold rounded-lg hover:bg-gray-100 transition-all border border-gray-200">❌ Unavailable</button>
                        </div>
                    </div>

                    {{-- MESSAGE --}}
                    <div class="mb-6">
                        <label for="message" class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-2">Message *</label>
                        <textarea
                            id="message"
                            name="message"
                            rows="12"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-200 focus:border-[#154992] transition-all font-medium leading-relaxed resize-none"
                            placeholder="Write your price quote reply here..."
                            required>{{ old('message') }}</textarea>
                        @error('message') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- EMAIL PREVIEW INFO --}}
                    <div class="mb-6 p-4 bg-blue-50 border border-blue-100 rounded-xl">
                        <div class="flex items-center gap-2 text-xs font-bold text-[#154992] mb-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                            Email Preview
                        </div>
                        <p class="text-xs text-gray-600">
                            This will be sent as a <strong>branded HTML email</strong> from <strong>{{ config('mail.from.address') }}</strong> via <strong>{{ config('mail.mailers.smtp.host') }}</strong>.
                            The email will include the Ammar Al-Saadi logo header and product reference.
                        </p>
                    </div>

                    {{-- SUBMIT --}}
                    <div class="flex items-center gap-4">
                        <button type="submit" id="send-btn" class="flex-grow flex items-center justify-center gap-2 px-6 py-3.5 bg-[#154992] text-white text-sm font-black rounded-xl hover:bg-blue-800 transition-all shadow-lg shadow-blue-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                            Send Email Reply
                        </button>
                        <a href="{{ route('portal.quotations') }}" class="px-6 py-3.5 bg-gray-100 text-gray-600 text-sm font-bold rounded-xl hover:bg-gray-200 transition-all">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

<script>
const templates = {
    standard: {
        subject: 'Price Quotation for: {{ $quotation->product_title }}',
        message: `Dear {{ $quotation->name }},

Thank you for your interest in {{ $quotation->product_title }}.

We are pleased to provide you with the following price quotation:

Product: {{ $quotation->product_title }}
Price: [Enter Price Here]
Availability: In Stock
Delivery Time: [Enter Delivery Timeline]
Warranty: [Enter Warranty Details]

This quotation is valid for 7 business days from the date of this email.

To proceed with your order, please reply to this email or contact us directly. We would be happy to answer any questions you may have.

Best regards,
Ammar Al-Saadi Sales Team
📞 +962 [Phone Number]
📧 Info@al-saadi-shop.example.com
🌐 www.al-saadi-shop.example.com`
    },
    discount: {
        subject: 'Special Offer — {{ $quotation->product_title }}',
        message: `Dear {{ $quotation->name }},

Great news! We have a special offer for the {{ $quotation->product_title }} you inquired about.

🏷 SPECIAL PRICING:
────────────────────
Regular Price: [Enter Regular Price]
Your Special Price: [Enter Discounted Price]
You Save: [Enter Savings Amount]
────────────────────

This exclusive offer is available for a limited time only.

Conditions:
• Valid until [Enter Expiry Date]
• Subject to availability
• [Any other conditions]

To place your order or for more information, simply reply to this email. We're here to help!

Best regards,
Ammar Al-Saadi Sales Team
📞 +962 [Phone Number]
📧 Info@al-saadi-shop.example.com`
    },
    inquiry: {
        subject: 'Re: Your Price Inquiry for {{ $quotation->product_title }}',
        message: `Dear {{ $quotation->name }},

Thank you for reaching out to Ammar Al-Saadi regarding the {{ $quotation->product_title }}.

To provide you with the most accurate price quotation, we need a few more details:

1. What quantity are you looking to order?
2. Do you need installation or setup services?
3. Are there any specific technical requirements?
4. What is your preferred delivery timeframe?

Once we have this information, we will prepare a detailed quotation for you within 24 business hours.

Thank you for your patience and we look forward to hearing from you.

Best regards,
Ammar Al-Saadi Sales Team
📞 +962 [Phone Number]
📧 Info@al-saadi-shop.example.com`
    },
    unavailable: {
        subject: 'Re: Your Inquiry for {{ $quotation->product_title }}',
        message: `Dear {{ $quotation->name }},

Thank you for contacting Ammar Al-Saadi.

We regret to inform you that the {{ $quotation->product_title }} is currently [out of stock / discontinued / temporarily unavailable].

However, we would like to suggest the following alternatives that may meet your needs:

• [Alternative Product 1] — [Brief Description]
• [Alternative Product 2] — [Brief Description]

We can also notify you when the product becomes available again if you would like.

We apologize for any inconvenience and hope we can assist you with an alternative solution.

Best regards,
Ammar Al-Saadi Sales Team
📞 +962 [Phone Number]
📧 Info@al-saadi-shop.example.com`
    }
};

function applyTemplate(type) {
    const t = templates[type];
    document.getElementById('subject').value = t.subject;
    document.getElementById('message').value = t.message;
    document.getElementById('message').focus();
}

document.getElementById('reply-form').addEventListener('submit', function() {
    const btn = document.getElementById('send-btn');
    btn.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg> Sending...';
    btn.disabled = true;
});
</script>

@endsection
