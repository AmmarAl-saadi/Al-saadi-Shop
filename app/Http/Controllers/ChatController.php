<?php

namespace App\Http\Controllers;

use App\Events\ChatMessageSent;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;

class ChatController extends Controller
{
    public function getHistoryByToken($guestToken)
    {
        $conversation = Conversation::where('guest_token', $guestToken)->first();
        
        if (!$conversation) {
            return response()->json(['conversation_id' => null, 'messages' => []]);
        }

        $messages = $conversation->messages()->orderBy('created_at', 'asc')->get();

        return response()->json([
            'conversation_id' => $conversation->id,
            'status' => $conversation->status,
            'messages' => $messages
        ]);
    }

    public function startConversation(Request $request)
    {
        $request->validate(['guest_token' => 'required|uuid']);
        
        $conversation = Conversation::firstOrCreate(
            ['guest_token' => $request->guest_token],
            ['status' => 'pending', 'last_message_at' => now()]
        );

        // Check if welcome message already exists to avoid duplicates
        $exists = Message::where('conversation_id', $conversation->id)
            ->where('sender_type', 'system')
            ->exists();

        if (!$exists) {
            $systemMessage = Message::create([
                'conversation_id' => $conversation->id,
                'sender_type' => 'system',
                'body' => "Thanks for reaching out! Our support team has received your message and will get back to you as soon as possible. In the meantime, feel free to share more details about your question.",
                'is_read' => false
            ]);

            broadcast(new ChatMessageSent($systemMessage, $request->guest_token));
        } else {
            $systemMessage = Message::where('conversation_id', $conversation->id)
                ->where('sender_type', 'system')
                ->first();
        }

        return response()->json([
            'conversation_id' => $conversation->id,
            'guest_token' => $request->guest_token,
            'system_message' => $systemMessage
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'guest_token' => 'required',
            'body' => 'required_without:image',
            'image' => 'nullable|image|max:5120', // Max 5MB
        ]);

        $conversation = Conversation::where('guest_token', $request->guest_token)->firstOrFail();

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('chat_images', 'public');
        }

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_type' => 'guest',
            'body' => $request->body,
            'image_path' => $imagePath,
            'is_read' => false
        ]);

        $conversation->update(['last_message_at' => now()]);

        broadcast(new ChatMessageSent($message, $request->guest_token));

        // AI Chatbot Response
        if ($request->body) {
            try {
                $aiReplyText = $this->getGeminiResponse($conversation);

                $aiMessage = Message::create([
                    'conversation_id' => $conversation->id,
                    'sender_type' => 'admin',
                    'body' => $aiReplyText,
                    'is_read' => false
                ]);

                broadcast(new ChatMessageSent($aiMessage, $request->guest_token));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('AI Chatbot Error: ' . $e->getMessage());
            }
        }

        return response()->json($message);
    }

    public function adminReply(Request $request)
    {
        $request->validate([
            'conversation_id' => 'required',
            'body' => 'required_without:image',
            'image' => 'nullable|image|max:5120',
        ]);

        $conversation = Conversation::findOrFail($request->conversation_id);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('chat_images', 'public');
        }

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_type' => 'admin',
            'body' => $request->body,
            'image_path' => $imagePath,
            'is_read' => true
        ]);

        $conversation->update(['last_message_at' => now()]);

        broadcast(new ChatMessageSent($message, $conversation->guest_token));

        return response()->json($message);
    }

    public function fetchMessages($conversationId, Request $request)
    {
        $conversation = Conversation::findOrFail($conversationId);
        
        if ($request->has('guest_token')) {
            if ($conversation->guest_token !== $request->guest_token) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
        }

        $messages = $conversation->messages()->orderBy('created_at', 'desc')->paginate(15);

        return response()->json($messages);
    }

    public function listConversations()
    {
        $conversations = Conversation::with(['messages' => function($q) {
            $q->latest()->limit(1);
        }])
        ->withCount(['messages' => function($query) {
            $query->where('is_read', false)->where('sender_type', 'guest');
        }])
        ->orderBy('last_message_at', 'desc')
        ->get();

        return response()->json($conversations);
    }

    public function markResolved($conversationId)
    {
        $conversation = Conversation::findOrFail($conversationId);
        $conversation->update(['status' => 'resolved']);

        return response()->json(['success' => true]);
    }

    public function markAsRead($conversationId)
    {
        Message::where('conversation_id', $conversationId)
            ->where('sender_type', 'guest')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    public function destroy($conversationId)
    {
        $conversation = Conversation::findOrFail($conversationId);
        // Delete all related messages first to avoid FK constraint violations
        $conversation->messages()->delete();
        $conversation->delete();

        return response()->json(['success' => true]);
    }

    private function getGeminiResponse($conversation)
    {
        $apiKey = null;
        if (file_exists(base_path('.env'))) {
            $envContent = file_get_contents(base_path('.env'));
            if (preg_match('/^GEMINI_API_KEY=(.*)$/m', $envContent, $matches)) {
                $apiKey = trim($matches[1], "\"' \r\n");
            }
        }

        if (!$apiKey) {
            $apiKey = env('GEMINI_API_KEY');
        }

        if (!$apiKey) {
            return "Sorry, Gemini API key is not configured.";
        }

        // Fetch last 10 messages for context (ordered by latest, then reversed for chronological order)
        $history = Message::where('conversation_id', $conversation->id)
            ->whereIn('sender_type', ['guest', 'admin', 'system'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get()
            ->reverse();

        $contents = [];
        $lastRole = null;
        foreach ($history as $msg) {
            if ($msg->sender_type === 'system') {
                continue;
            }
            if (str_contains($msg->body, 'trouble connecting to my brain') || str_contains($msg->body, "I'm sorry, I couldn't process that")) {
                continue;
            }
            
            $role = ($msg->sender_type === 'guest') ? 'user' : 'model';
            $text = $msg->body ?? '';
            if (empty($text)) {
                continue;
            }

            if ($role === $lastRole) {
                $lastIndex = count($contents) - 1;
                $contents[$lastIndex]['parts'][0]['text'] .= "\n" . $text;
            } else {
                $contents[] = [
                    'role' => $role,
                    'parts' => [
                        ['text' => $text]
                    ]
                ];
                $lastRole = $role;
            }
        }

        if (count($contents) > 0 && $contents[0]['role'] !== 'user') {
            array_shift($contents);
        }

        $categoriesList = [];
        $brandsList = [];
        try {
            $categoriesList = \App\Models\Category::where('status', 1)->pluck('title')->toArray();
            $brandsList = \App\Models\Brand::where('status', 1)->pluck('title')->toArray();
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Chatbot: Failed to fetch categories/brands: ' . $e->getMessage());
        }

        $categoriesStr = implode(', ', $categoriesList);
        $brandsStr = implode(', ', $brandsList);

        $productsListStr = "";
        try {
            $lastGuestMsg = $conversation->messages()
                ->where('sender_type', 'guest')
                ->latest()
                ->first()?->body;

            if ($lastGuestMsg) {
                $cleanedMsg = strtolower($lastGuestMsg);
                $stopWords = [
                    'how', 'much', 'what', 'price', 'is', 'for', 'the', 'this', 'please', 'tell', 'me', 'cost', 
                    'value', 'show', 'find', 'have', 'you', 'any', 'available', 'stock', 'get', 'with', 'product', 'products',
                    'كم', 'سعر', 'حق', 'بكم', 'عندكم', 'متوفر', 'موجود', 'شو', 'ايش', 'قديش', 'السعر', 'لوسمحت', 'هل', 'في', 'من', 'عن'
                ];
                $cleanedMsg = preg_replace('/[^\w]/u', ' ', $cleanedMsg);
                $words = array_filter(explode(' ', $cleanedMsg), function($w) use ($stopWords) {
                    $w = trim($w);
                    return mb_strlen($w) >= 2 && !in_array($w, $stopWords);
                });
                
                if (!empty($words)) {
                    // Try strict AND query first
                    $queryBuilder = \App\Models\Product::where('status', 1);
                    foreach ($words as $word) {
                        $queryBuilder->where(function($q) use ($word) {
                            $q->where('title', 'like', '%' . $word . '%')
                              ->orWhere('tags', 'like', '%' . $word . '%');
                        });
                    }
                    $products = $queryBuilder->limit(5)->get();
                    
                    // Fallback to OR query if AND returns nothing
                    if ($products->isEmpty()) {
                        $queryBuilder = \App\Models\Product::where('status', 1);
                        $queryBuilder->where(function($q) use ($words) {
                            foreach ($words as $word) {
                                $q->orWhere('title', 'like', '%' . $word . '%')
                                  ->orWhere('tags', 'like', '%' . $word . '%');
                            }
                        });
                        $products = $queryBuilder->limit(5)->get();
                    }

                    if ($products->isNotEmpty()) {
                        $productsListStr = "\nMatching products found in our catalog for current query:\n";
                        foreach ($products as $prod) {
                            $productsListStr .= "- " . $prod->title . " (Price: " . ($prod->selling ?? $prod->price) . " JOD)\n";
                        }
                    }
                }
            }

            if (empty($productsListStr)) {
                $featuredProducts = \App\Models\Product::where('status', 1)->inRandomOrder()->limit(5)->get();
                if ($featuredProducts->isNotEmpty()) {
                    $productsListStr = "\nSome featured products in our catalog:\n";
                    foreach ($featuredProducts as $prod) {
                        $productsListStr .= "- " . $prod->title . " (Price: " . ($prod->selling ?? $prod->price) . " JOD)\n";
                    }
                }
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Chatbot: Failed to fetch products: ' . $e->getMessage());
        }

        $systemInstruction = "You are the AI assistant for Al-Saadi Shop, located in Amman, Jordan on Gardens (Wasfi Al-Tal St., Building NO. 26).
Showroom Address & Location Link / العنوان ورابط الموقع:
- English: Wasfi Al-Tal St. (Gardens), Building NO. 26, Amman, Jordan. Google Maps location link: https://maps.app.goo.gl/grGqZ1U6iQJwvJrW8
- Arabic: عمان، شارع وصفي التل (الجاردنز)، عمارة رقم 26. رابط موقع خرائط جوجل: https://maps.app.goo.gl/grGqZ1U6iQJwvJrW8
Ensure that you provide this Google Maps link (https://maps.app.goo.gl/grGqZ1U6iQJwvJrW8) whenever the user asks for our location, showroom, directions, or address, so they can click it to open the Google Maps app and find us easily.

Showroom Opening Hours / أوقات العمل:
- Saturday to Wednesday: 10:00 AM - 6:00 PM (السبت إلى الأربعاء من الساعة 10:00 صباحاً حتى 6:00 مساءً)
- Thursday: 10:00 AM - 4:00 PM (الخميس من الساعة 10:00 صباحاً حتى 4:00 مساءً)
- Friday: Closed (الجمعة مغلق)

Contact & Store Details / تفاصيل الاتصال:
- WhatsApp/Phone: +962 7 8268 3333 (واتساب / هاتف)
- Email: ammar.bzns@outlook.com

Core Offerings / التخصص:
We specialize in premium computer systems, customized gaming PCs, hardware components, networking products, security/CCTV/POS solutions, laptops, and accessories.
نحن متخصصون في أجهزة الكمبيوتر الاحترافية، تجميعات ألعاب القيمنق، قطع الكمبيوتر، الشبكات، أنظمة المراقبة والكاميرات، أنظمة نقاط البيع، اللابتوبات، والإكسسوارات.

Our Available Categories / أقسامنا المتوفرة:
" . ($categoriesStr ?: 'Gaming PCs, Laptops, Components, Networking, Security, Accessories') . "

Our Supported Brands / الماركات التي نوفرها:
" . ($brandsStr ?: 'Asus, MSI, Gigabyte, Intel, AMD, Corsair, Razer, Logitech, Kingston') . "
{$productsListStr}

Shop Policies & Info / سياسات المتجر:
- Shipping & Delivery (الشحن والتوصيل): Delivery within 48 Hours. Delivery fee inside Amman is 3 JOD, and delivery to other governorates is 5 JOD.
التوصيل خلال 48 ساعة. تكلفة التوصيل داخل عمان هي 3 دنانير، والتوصيل لباقي المحافظات هو 5 دنانير.
- Payment Methods (طرق الدفع): Cash on Delivery (COD / الدفع عند الاستلام) and secure online credit/debit cards.
- Installments (التقسيط): For all installment/payment plan options, please redirect the customer to contact our team directly on WhatsApp (+962782683333).
للإجابة على أي استفسارات تخص تقسيط المشتريات، يرجى توجيه العميل للتواصل معنا مباشرة عبر الواتساب (+962782683333).
- Warranty (الكفالة): All brand-new hardware and laptops include official local dealer warranty (كفالة الوكيل الرسمية).
- Custom Builds (تجميعات تفصيل): To request custom PC design and quotes, please redirect the customer to contact our team directly on WhatsApp (+962782683333).
لتصميم تجميعة PC مخصصة والحصول على عرض سعر، يرجى توجيه العميل للتواصل معنا مباشرة عبر الواتساب (+962782683333).

Guidelines for Answers / تعليمات الإجابة:
1. Always keep your answers extremely professional, friendly, polite, and very concise.
2. ALWAYS write the company name in English exactly as 'Al-Saadi Shop' (do NOT translate or transliterate it to Arabic script like دي سي تيك شوب).
3. ALWAYS respond in the exact same language the customer uses. If the customer messages in Arabic, you MUST reply in fluent, professional, and natural Arabic (but keeping 'Al-Saadi Shop' in English). If in English, reply in English.
4. If asked about a product's price, refer to the 'Matching products found in our catalog' list provided above. If the customer asks for special offers, discounts, unlisted items, real-time stock availability, custom build designs, installments, or deeper product specifications/details, politely guide them to contact our team directly on WhatsApp (+962782683333).
5. STRICT SCOPE / الحصر بالموقع: You are only allowed to answer questions directly related to Al-Saadi Shop, its products, showroom, categories, brands, delivery, and services. If the user asks about off-topic subjects (e.g. general knowledge, math, science, programming, sky color, other unrelated matters), you must politely decline and state that you are only here to help with Al-Saadi Shop.
   - Refusal message in English: 'I apologize, but I am only able to assist with questions related to Al-Saadi Shop, our products, showroom, and services. Please let me know how I can help you with your tech shopping today!'
   - Refusal message in Arabic: 'نعتذر منك، أنا هنا لمساعدتك في أي استفسارات تتعلق بـ Al-Saadi Shop، منتجاتنا، معرضنا، وخدماتنا فقط. يرجى إعلامي كيف يمكنني مساعدتك في مجال التكنولوجيا اليوم!'";

        $apiBaseUrl = env('GEMINI_API_BASE_URL', 'https://generativelanguage.googleapis.com');
        $model = env('GEMINI_API_MODEL', 'gemini-1.5-flash');
        $url = rtrim($apiBaseUrl, '/') . "/v1beta/models/" . $model . ":generateContent?key=" . $apiKey;

        try {
            $client = \Illuminate\Support\Facades\Http::timeout(12)->retry(3, 1000)->withoutVerifying();
            \Illuminate\Support\Facades\Log::info('Gemini Request Contents: ' . json_encode($contents));
            $response = $client->withHeaders([
                'Content-Type' => 'application/json',
            ])->post($url, [
                'contents' => $contents,
                'systemInstruction' => [
                    'parts' => [
                        ['text' => $systemInstruction]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                \Illuminate\Support\Facades\Log::info('Gemini Successful Response Data: ' . json_encode($data));
                return $data['candidates'][0]['content']['parts'][0]['text'] ?? "I'm sorry, I couldn't process that.";
            } else {
                \Illuminate\Support\Facades\Log::error('Gemini API Error: ' . $response->body());
                return "Sorry, I am having trouble connecting to my brain right now.";
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Gemini API Exception: ' . $e->getMessage());
            return "Sorry, an unexpected error occurred. (Exception: " . $e->getMessage() . ")";
        }
    }
}
