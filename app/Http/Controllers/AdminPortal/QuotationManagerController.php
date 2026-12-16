<?php

namespace App\Http\Controllers\AdminPortal;

use App\Http\Controllers\Controller;
use App\Models\Quotation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Config;

class QuotationManagerController extends Controller
{
    public function index(Request $request)
    {
        $query = Quotation::with('admin');

        if ($request->q) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'LIKE', "%{$q}%")
                    ->orWhere('email', 'LIKE', "%{$q}%")
                    ->orWhere('product_title', 'LIKE', "%{$q}%")
                    ->orWhere('company', 'LIKE', "%{$q}%");
            });
        }

        $statusFilter = $request->status ?? 'all';
        if ($statusFilter === 'new') {
            $query->where('viewed', 0);
        } elseif ($statusFilter === 'viewed') {
            $query->where('viewed', 1);
        } elseif ($statusFilter === 'replied') {
            $query->where('viewed', 2);
        }

        $quotations = $query->orderBy('created_at', 'desc')->paginate(15);

        $stats = [
            'total'   => Quotation::count(),
            'new'     => Quotation::where('viewed', 0)->count(),
            'viewed'  => Quotation::where('viewed', 1)->count(),
            'replied' => Quotation::where('viewed', 2)->count(),
        ];

        return view('admin.quotations.index', compact('quotations', 'stats', 'statusFilter'));
    }

    public function show($id)
    {
        $quotation = Quotation::findOrFail($id);

        // Mark as viewed if it was new
        if ($quotation->viewed == 0) {
            $quotation->viewed = 1;
            $quotation->save();
        }

        return view('admin.quotations.show', compact('quotation'));
    }

    public function reply(Request $request, $id)
    {
        $quotation = Quotation::findOrFail($id);

        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $subject = $request->subject;
        $message = $request->message;
        $recipientEmail = $quotation->email;
        $recipientName  = $quotation->name;
        $productTitle   = $quotation->product_title;

        try {
            Mail::send([], [], function ($mail) use ($recipientEmail, $recipientName, $subject, $message, $productTitle) {
                $htmlBody = '
                <!DOCTYPE html>
                <html>
                <head>
                    <meta charset="UTF-8">
                    <style>
                        body { font-family: Arial, sans-serif; background: #f5f5f5; margin: 0; padding: 20px; }
                        .container { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
                        .header { background: #154992; color: white; padding: 30px 40px; }
                        .header h1 { margin: 0; font-size: 22px; font-weight: 800; }
                        .header p { margin: 6px 0 0; font-size: 13px; opacity: 0.85; }
                        .body { padding: 35px 40px; color: #333; line-height: 1.7; font-size: 15px; }
                        .product-tag { display: inline-block; background: #EEF3FF; color: #154992; padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 700; margin-bottom: 20px; }
                        .message-box { background: #f9f9f9; border-left: 4px solid #154992; padding: 20px 24px; border-radius: 0 8px 8px 0; margin: 20px 0; white-space: pre-wrap; }
                        .footer { background: #f5f7ff; padding: 20px 40px; text-align: center; font-size: 12px; color: #888; border-top: 1px solid #e8eaf0; }
                        .footer strong { color: #154992; }
                    </style>
                </head>
                <body>
                    <div class="container">
                        <div class="header">
                            <h1>DC Tech — Price Quotation Reply</h1>
                            <p>We have a response to your price inquiry</p>
                        </div>
                        <div class="body">
                            <p>Dear <strong>' . htmlspecialchars($recipientName) . '</strong>,</p>
                            <span class="product-tag">📦 ' . htmlspecialchars($productTitle) . '</span>
                            <div class="message-box">' . nl2br(htmlspecialchars($message)) . '</div>
                            <p>If you have further questions, feel free to reply to this email or contact us directly.</p>
                            <p>Best regards,<br><strong>DC Tech Team</strong></p>
                        </div>
                        <div class="footer">
                            <p>© ' . date('Y') . ' <strong>DC Tech Store</strong> — All rights reserved.</p>
                            <p>This email was sent in response to a price quotation request on our website.</p>
                        </div>
                    </div>
                </body>
                </html>';

                $mail->to($recipientEmail, $recipientName)
                     ->subject($subject)
                     ->html($htmlBody);
            });

            // Mark as replied (viewed = 2)
            $quotation->viewed = 2;
            $quotation->save();

            return redirect()->route('portal.quotations.show', $id)
                ->with('success', "✅ Reply sent successfully to {$recipientEmail}!");

        } catch (\Exception $e) {
            return redirect()->route('portal.quotations.show', $id)
                ->with('error', '❌ Failed to send email: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $quotation = Quotation::findOrFail($id);
        $quotation->delete();

        return redirect()->route('portal.quotations')
            ->with('success', 'Quotation deleted successfully.');
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->ids ?? [];
        if (!empty($ids)) {
            Quotation::whereIn('id', $ids)->delete();
        }
        return redirect()->route('portal.quotations')
            ->with('success', count($ids) . ' quotation(s) deleted.');
    }

    public function testEmail(Request $request)
    {
        $request->validate([
            'test_email' => 'required|email',
        ]);

        try {
            Mail::send([], [], function ($mail) use ($request) {
                $htmlBody = '
                <html><body style="font-family:Arial,sans-serif;padding:30px;background:#f5f5f5;">
                    <div style="max-width:500px;margin:0 auto;background:#fff;border-radius:12px;padding:30px;box-shadow:0 4px 20px rgba(0,0,0,0.08);">
                        <h2 style="color:#154992;margin-top:0;">✅ Gmail SMTP Test Successful!</h2>
                        <p>Your DC Tech Admin Portal email configuration is working correctly.</p>
                        <p style="color:#666;font-size:13px;">Sent at: ' . now()->format('Y-m-d H:i:s') . '</p>
                        <hr style="border:none;border-top:1px solid #eee;margin:20px 0;">
                        <p style="color:#154992;font-weight:bold;">DC Tech Store</p>
                    </div>
                </body></html>';

                $mail->to($request->test_email)
                     ->subject('DC Tech - Email Configuration Test')
                     ->html($htmlBody);
            });

            return redirect()->route('portal.quotations.email_settings')
                ->with('success', "✅ Test email sent successfully to {$request->test_email}! Check your inbox.");

        } catch (\Exception $e) {
            return redirect()->route('portal.quotations.email_settings')
                ->with('error', '❌ Test failed: ' . $e->getMessage());
        }
    }

    public function emailSettings()
    {
        $config = [
            'mailer'       => config('mail.default'),
            'host'         => config('mail.mailers.smtp.host'),
            'port'         => config('mail.mailers.smtp.port'),
            'username'     => config('mail.mailers.smtp.username'),
            'encryption'   => config('mail.mailers.smtp.encryption'),
            'from_address' => config('mail.from.address'),
            'from_name'    => config('mail.from.name'),
        ];

        return view('admin.quotations.email_settings', compact('config'));
    }

    public function create()
    {
        $admin = auth('admin')->user();
        $isSuperAdmin = $admin ? $admin->hasRole('super-admin') : false;

        $query = Quotation::with('admin');
        if (!$isSuperAdmin && $admin) {
            $query->where('admin_id', $admin->id);
        }

        $myQuotations = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.quotations.create', compact('isSuperAdmin', 'myQuotations'));
    }

    public function searchProducts(Request $request)
    {
        $search = $request->input('search');
        if (empty($search)) {
            return response()->json([]);
        }
        
        $products = \App\Models\Product::where('title', 'like', "%{$search}%")
            ->orWhere('slug', 'like', "%{$search}%")
            ->orWhere('tags', 'like', "%{$search}%")
            ->limit(10)
            ->get(['id', 'title', 'image', 'selling']);
        
        foreach ($products as $product) {
            $product->image_url = $product->image ? asset('uploads/' . $product->image) : null;
        }

        return response()->json($products);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required',
            'items.*.product_title' => 'required|string|max:255',
            'items.*.product_price' => 'required|numeric|min:0',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $items = [];
        $grandTotal = 0;

        foreach ($request->items as $item) {
            $lineTotal = (float)$item['product_price'] * (int)$item['quantity'];
            $grandTotal += $lineTotal;

            $imagePath = null;
            // Check if it's a catalog product, load its image
            if (isset($item['product_id']) && $item['product_id'] > 0) {
                $prod = \App\Models\Product::find($item['product_id']);
                if ($prod && $prod->image) {
                    $imagePath = $prod->image;
                }
            }

            // Check if there is an uploaded custom image for this item
            if (isset($item['temp_image_id'])) {
                $tempImgId = $item['temp_image_id'];
                if ($request->hasFile("custom_images.$tempImgId")) {
                    $file = $request->file("custom_images.$tempImgId");
                    if ($file->isValid()) {
                        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                        $file->move(public_path('uploads'), $filename);
                        $imagePath = $filename;
                    }
                }
            }

            $items[] = [
                'product_id' => $item['product_id'],
                'product_title' => $item['product_title'],
                'product_price' => (float)$item['product_price'],
                'quantity' => (int)$item['quantity'],
                'total_price' => $lineTotal,
                'description' => $item['description'] ?? '',
                'product_image' => $imagePath,
            ];
        }

        $firstItem = $items[0] ?? [
            'product_title' => 'N/A',
            'product_price' => 0,
            'quantity' => 0,
        ];

        $quotation = Quotation::create([
            'name' => $request->name,
            'company' => $request->company,
            'email' => $request->email ?? '',
            'phone' => $request->phone ?? '',
            'product_title' => count($items) === 1 ? $firstItem['product_title'] : $firstItem['product_title'] . ' and ' . (count($items) - 1) . ' more item(s)',
            'product_price' => $firstItem['product_price'],
            'quantity' => count($items) === 1 ? $firstItem['quantity'] : array_sum(array_column($items, 'quantity')),
            'total_price' => $grandTotal,
            'items' => json_encode($items),
            'viewed' => 1,
            'admin_id' => auth('admin')->id(),
        ]);

        return redirect()->route('portal.quotations.show', $quotation->id)
            ->with('success', 'Quotation created successfully.')
            ->with('download_pdf', $quotation->id);
    }

    public function downloadPdf($id)
    {
        $quotation = Quotation::findOrFail($id);

        $items = [];
        if ($quotation->items) {
            $items = json_decode($quotation->items, true);
        }

        $findImagePath = function($filename) {
            if (!$filename) return null;
            $paths = [
                public_path('uploads/' . $filename),
                base_path('uploads/' . $filename),
                base_path('../uploads/' . $filename),
            ];
            foreach ($paths as $path) {
                if (file_exists($path)) return $path;
            }
            return null;
        };

        $getMimeType = function($path) {
            if (function_exists('mime_content_type')) {
                $mime = @mime_content_type($path);
                if ($mime) return $mime;
            }
            $imgInfo = @getimagesize($path);
            if ($imgInfo && isset($imgInfo['mime'])) {
                return $imgInfo['mime'];
            }
            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            if ($ext === 'jpg' || $ext === 'jpeg') return 'image/jpeg';
            if ($ext === 'png') return 'image/png';
            if ($ext === 'gif') return 'image/gif';
            return 'image/' . $ext;
        };

        foreach ($items as &$item) {
            if (isset($item['product_image']) && $item['product_image']) {
                $imagePath = $findImagePath($item['product_image']);
                if ($imagePath && is_file($imagePath) && is_readable($imagePath) && filesize($imagePath) > 0) {
                    $imageData = base64_encode(file_get_contents($imagePath));
                    $item['product_image'] = 'data:' . $getMimeType($imagePath) . ';base64,' . $imageData;
                } else {
                    $item['product_image'] = null;
                }
            }
        }

        $dbLogo = \App\Models\SiteSetting::first()->header_logo ?? null;
        $logoPath = $findImagePath($dbLogo) ?: $findImagePath('logo-jshop.png');
        $logoBase64 = null;
        if ($logoPath && is_file($logoPath) && is_readable($logoPath) && filesize($logoPath) > 0) {
            $logoData = base64_encode(file_get_contents($logoPath));
            $logoBase64 = 'data:' . $getMimeType($logoPath) . ';base64,' . $logoData;
        }

        $rawTotalPrice = (float)$quotation->total_price;
        $quantity = $quotation->quantity ?: 1;
        if ($rawTotalPrice <= 0 && $quotation->product_price > 0) {
            $rawTotalPrice = (float)$quotation->product_price * $quantity;
        }
        $priceBeforeTax = $rawTotalPrice / 1.16;
        $taxAmount = $rawTotalPrice - $priceBeforeTax;

        // Find single product information if items list is empty
        $productId = null;
        $productImageBase64 = null;
        $categorySlug = null;
        if (empty($items)) {
            $product = \App\Models\Product::with('category')
                ->where('title', trim($quotation->product_title))
                ->first();
            if (!$product) {
                $product = \App\Models\Product::with('category')
                    ->where('title', 'like', '%' . trim($quotation->product_title) . '%')
                    ->first();
            }
            if ($product) {
                $productId = $product->id;
                $categorySlug = $product->category ? $product->category->slug : 'product';
                if ($product->image) {
                    $imagePath = $findImagePath($product->image);
                    if ($imagePath && is_file($imagePath) && is_readable($imagePath) && filesize($imagePath) > 0) {
                        $imageData = base64_encode(file_get_contents($imagePath));
                        $productImageBase64 = 'data:' . $getMimeType($imagePath) . ';base64,' . $imageData;
                    }
                }
            }
        }

        $data = [
            'quotation_number' => 'Q-' . str_pad($quotation->id, 6, '0', STR_PAD_LEFT),
            'logo' => $logoBase64,
            'name' => $quotation->name,
            'company' => $quotation->company,
            'phone' => $quotation->phone,
            'email' => $quotation->email,
            'items' => $items,
            'product_id' => $productId,
            'product_image' => $productImageBase64,
            'category_slug' => $categorySlug,
            'product_title' => $quotation->product_title,
            'quantity' => $quantity,
            'product_price' => $quotation->product_price,
            'price_before_tax' => number_format($priceBeforeTax, 2, '.', ''),
            'tax_amount' => number_format($taxAmount, 2, '.', ''),
            'total_price' => number_format($rawTotalPrice, 2, '.', ''),
            'client_base_url' => config('app.url') ?? 'http://localhost:8000',
        ];

        // Increase regex limits massively to handle large HTML in PDF generation
        ini_set('pcre.backtrack_limit', 5000000);
        ini_set('pcre.recursion_limit', 2000000);
        
        $mpdf = app(\Mpdf\Mpdf::class);
        $mpdf->showImageErrors = true;
        
        $html = view('pdf.quotation', $data)->render();
        $mpdf->WriteHTML($html);
        
        return response($mpdf->Output("Quotation-{$quotation->id}.pdf", 'D'))
            ->header('Content-Type', 'application/pdf');
    }
}
