<?php

namespace App\Http\Controllers\AdminPortal;

use App\Http\Controllers\Controller;
use App\Models\FooterImageLink;
use App\Models\Product;
use App\Models\Setting;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class InstagramPostController extends Controller
{
    public function create()
    {
        $siteSetting = SiteSetting::first();
        $contactSetting = Setting::first();
        $socialLinks = FooterImageLink::where('type', 2)->where('status', 1)->orderBy('created_at')->get();

        $siteLogoUrl = asset('images/logo.png');

        return view('admin.instagram_post.create', compact('siteSetting', 'contactSetting', 'socialLinks', 'siteLogoUrl'));
    }

    public function searchProducts(Request $request)
    {
        $search = $request->input('search');
        if (empty($search)) {
            return response()->json([]);
        }

        $products = Product::where('title', 'like', "%{$search}%")
            ->orWhere('slug', 'like', "%{$search}%")
            ->orWhere('tags', 'like', "%{$search}%")
            ->limit(10)
            ->get(['id', 'title', 'image', 'selling']);

        foreach ($products as $product) {
            $product->image_url = $product->image ? asset('uploads/' . $product->image) : null;
        }
        return response()->json($products);
    }

    public function productData($id)
    {
        $product = Product::with(['brand', 'category', 'product_image_names'])->find($id);
        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $overview = $product->overview ?? '';
        if ($overview) {
            $overview = preg_replace('/<img[^>]+>/i', '', $overview);
        }

        $galleryImages = [];
        if ($product->product_image_names) {
            foreach ($product->product_image_names as $img) {
                $galleryImages[] = asset('uploads/' . $img->image);
            }
        }

        return response()->json([
            'id' => $product->id,
            'title' => $product->title,
            'overview' => $overview,
            'description' => $product->description ?? '',
            'price' => $product->selling > 0 ? $product->selling : ($product->offered > 0 ? $product->offered : ''),
            'category_title' => $product->category->title ?? null,
            'product_image_url' => $product->image ? asset('uploads/' . $product->image) : null,
            'brand_image_url' => ($product->brand && $product->brand->image)
                ? asset('uploads/' . $product->brand->image)
                : null,
            'brand_name' => $product->brand->title ?? null,
            'gallery_images' => $galleryImages,
            'product_url' => env('CLIENT_BASE_URL', 'https://al-saadi-shop.example.com') . '/' . ($product->category->slug ?? 'product') . '/product/' . $product->id,
        ]);
    }

    public function createDatasheet()
    {
        $siteSetting = SiteSetting::first();
        $contactSetting = Setting::first();
        $siteLogoUrl = asset('images/logo.png');

        return view('admin.datasheet.create', compact('siteSetting', 'contactSetting', 'siteLogoUrl'));
    }

    private function ensureProductPdfFonts(): void
    {
        $fontDir = storage_path('fonts');
        if (!is_dir($fontDir)) {
            @mkdir($fontDir, 0755, true);
        }

        $installedFontsPath = $fontDir . '/installed-fonts.json';
        $userFonts = is_readable($installedFontsPath)
            ? (json_decode(file_get_contents($installedFontsPath), true) ?: [])
            : [];

        $hasTahoma = false;
        if (isset($userFonts['tahoma']['normal'])) {
            $normalKey = $userFonts['tahoma']['normal'];
            if (str_contains((string) $normalKey, ':') || str_starts_with((string) $normalKey, '/')) {
                $hasTahoma = file_exists($normalKey . '.ttf') || file_exists((string) $normalKey);
            } else {
                $hasTahoma = file_exists($fontDir . '/' . $normalKey . '.ttf');
            }
        }

        if ($hasTahoma) {
            return;
        }

        $findFont = function (string $filename): ?string {
            foreach ([
                public_path('fonts/' . $filename),
                base_path('public/fonts/' . $filename),
                base_path('fonts/' . $filename),
            ] as $path) {
                if (file_exists($path)) {
                    return str_replace('\\', '/', realpath($path) ?: $path);
                }
            }

            return null;
        };

        $normalPath = $findFont('tahoma.ttf');
        $boldPath = $findFont('tahomabd.ttf');

        if (!$normalPath && !$boldPath) {
            return;
        }

        try {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML('<html><body></body></html>');
            $fontMetrics = $pdf->getDomPDF()->getFontMetrics();

            if ($normalPath) {
                $fontMetrics->registerFont(
                    ['family' => 'tahoma', 'weight' => 'normal', 'style' => 'normal'],
                    'file://' . $normalPath
                );
            }

            if ($boldPath) {
                $fontMetrics->registerFont(
                    ['family' => 'tahoma', 'weight' => 'bold', 'style' => 'normal'],
                    'file://' . $boldPath
                );
            }
        } catch (\Throwable $e) {
            \Log::warning('Tahoma font registration for product PDF failed: ' . $e->getMessage());
        }
    }

    public function generateDatasheet(Request $request)
    {
        try {
            $this->ensureProductPdfFonts();

            $title = $request->input('title', 'Product');
            $overview = $request->input('overview', '');
            $descriptionHtml = $request->input('description', '');
            $priceVal = $request->input('price');
            $originalPriceVal = $request->input('original_price');
            
            $hideQr = filter_var($request->input('hide_qr'), FILTER_VALIDATE_BOOLEAN);
            $hideLink = filter_var($request->input('hide_link'), FILTER_VALIDATE_BOOLEAN);
            $hidePrice = filter_var($request->input('hide_price'), FILTER_VALIDATE_BOOLEAN);

            // Construct a mock product object for the Blade template compatibility
            $product = new \stdClass();
            $product->title = $title;
            
            // Clean Overview and inject HTML bullet points
            if ($overview) {
                $overview = preg_replace('/<img[^>]+>/i', '', $overview);
                // If it's plain text with newlines or list items, parse them.
                // In details, we replace <li> tags to have bullet points:
                if (strpos($overview, '<li>') === false) {
                    $lines = array_filter(array_map('trim', explode("\n", $overview)));
                    $overviewHtml = '<ul>';
                    foreach ($lines as $line) {
                        $overviewHtml .= '<li><span style="color:#1a3a6b; font-weight:bold; margin-right:4px;">&#x2022;</span> ' . e($line) . '</li>';
                    }
                    $overviewHtml .= '</ul>';
                    $product->overview = $overviewHtml;
                } else {
                    $overview = str_replace('<li>', '<li><span style="color:#1a3a6b; font-weight:bold; margin-right:4px;">&#x2022;</span> ', $overview);
                    $product->overview = $overview;
                }
            } else {
                $product->overview = null;
            }

            // Find image path helper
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

            // Main Image
            $productImageBase64 = null;
            if ($request->input('main_image')) {
                $productImageBase64 = $request->input('main_image');
            }

            // Site Logo
            $logoBase64 = null;
            $specificLogoPath = base_path('images/logo.png');
            if (!file_exists($specificLogoPath)) {
                $specificLogoPath = public_path('images/logo.png');
            }
            if (file_exists($specificLogoPath)) {
                $logoData   = base64_encode(file_get_contents($specificLogoPath));
                $logoBase64 = 'data:image/png;base64,' . $logoData;
            } else {
                $dbLogo   = SiteSetting::first()->header_logo ?? null;
                $logoPath = $findImagePath($dbLogo) ?: $findImagePath('logo-jshop.png');
                if ($logoPath) {
                    $logoData   = base64_encode(file_get_contents($logoPath));
                    $logoBase64 = 'data:image/' . pathinfo($logoPath, PATHINFO_EXTENSION) . ';base64,' . $logoData;
                }
            }

            // Brand Logo
            $brandLogoBase64 = null;
            if ($request->input('brand_logo')) {
                $brandLogoBase64 = $request->input('brand_logo');
            }

            // Gallery Images
            $galleryImages = $request->input('gallery_images', []);
            if (!is_array($galleryImages)) {
                $galleryImages = [];
            }

            // Parse Description Specifications
            $sections = [];
            if ($descriptionHtml) {
                try {
                    $cleanText = function(string $text): string {
                        $decoded = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                        $decoded = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $decoded);
                        if (preg_match('/Ã[\x80-\xBF]/u', $decoded) || preg_match('/Â[\x80-\xFF]/u', $decoded)) {
                            $fixed = mb_convert_encoding($decoded, 'UTF-8', 'Windows-1252');
                            if (mb_check_encoding($fixed, 'UTF-8')) {
                                $decoded = $fixed;
                            }
                        }
                        $decoded = preg_replace('/(?:Ã|Â(?!\w)|¥|â€(?:™|œ|\x9d)|\x{FFFD})/u', '', $decoded);
                        return trim($decoded);
                    };

                    $descriptionHtml = preg_replace('/<img[^>]+>/i', '', $descriptionHtml);

                    // Standardize headings to h3, matching the Nuxt frontend
                    $descriptionHtml = preg_replace('/<p>\s*<strong[^>]*>(.*?)<\/strong>\s*<\/p>/i', '<h3>$1</h3>', $descriptionHtml);
                    $descriptionHtml = preg_replace('/<p>\s*<b[^>]*>(.*?)<\/b>\s*<\/p>/i', '<h3>$1</h3>', $descriptionHtml);
                    $descriptionHtml = preg_replace('/<strong[^>]*>(.*?)<\/strong>\s*<br[^>]*>/i', '<h3>$1</h3>', $descriptionHtml);
                    $descriptionHtml = preg_replace('/<b[^>]*>(.*?)<\/b>\s*<br[^>]*>/i', '<h3>$1</h3>', $descriptionHtml);
                    $descriptionHtml = preg_replace('/<h[2456][^>]*>/i', '<h3>', $descriptionHtml);
                    $descriptionHtml = preg_replace('/<\/h[2456]>/i', '</h3>', $descriptionHtml);

                    $sectionsSplit = preg_split('/<h3[^>]*>/i', $descriptionHtml);

                    foreach ($sectionsSplit as $idx => $secStr) {
                        if ($idx === 0) continue; // Skip content before first heading

                        $parts = preg_split('/<\/h3>/i', $secStr, 2);
                        if (count($parts) < 2) continue;

                        $headingText = trim(strip_tags($parts[0]));
                        $bodyHtml = $parts[1];

                        if (strtolower($headingText) === 'general') {
                            $headingText = 'Specifications';
                        }

                        // Skip description sections
                        if (preg_match('/description/i', $headingText)) continue;

                        // Extract list items from body HTML
                        $bodyHtmlCleaned = preg_replace('/&nbsp;/i', ' ', $bodyHtml);
                        $bodyHtmlCleaned = str_replace("\xc2\xa0", ' ', $bodyHtmlCleaned);
                        $bodyHtmlCleaned = preg_replace('/\s+/', ' ', $bodyHtmlCleaned);
                        $bodyHtmlCleaned = preg_replace('/<img[\s\S]*?>/i', '', $bodyHtmlCleaned);

                        $rawItems = [];

                        if (stripos($bodyHtmlCleaned, '<tr') !== false) {
                            preg_match_all('/<tr[^>]*>([\s\S]*?)<\/tr>/i', $bodyHtmlCleaned, $trMatches);
                            foreach ($trMatches[1] as $tr) {
                                preg_match_all('/<td[^>]*>([\s\S]*?)<\/td>/i', $tr, $tdMatches);
                                if (count($tdMatches[1]) >= 2) {
                                    $cells = array_map(function($td) {
                                        return trim(strip_tags($td));
                                    }, $tdMatches[1]);
                                    $cells = array_filter($cells);
                                    if (count($cells) >= 2) {
                                        $rawItems[] = $cells[0] . ': ' . implode(' ', array_slice($cells, 1));
                                    } else if (count($cells) === 1) {
                                        $rawItems[] = $cells[0];
                                    }
                                } else {
                                    $content = trim(strip_tags($tr));
                                    if ($content) $rawItems[] = $content;
                                }
                            }
                        }
                        elseif (stripos($bodyHtmlCleaned, '<li') !== false) {
                            preg_match_all('/<li[^>]*>([\s\S]*?)<\/li>/i', $bodyHtmlCleaned, $liMatches);
                            foreach ($liMatches[1] as $li) {
                                $content = trim(strip_tags($li));
                                if ($content) $rawItems[] = $content;
                            }
                        }
                        else {
                            $delimited = preg_replace('/<\/p>/i', '|||', $bodyHtmlCleaned);
                            $delimited = preg_replace('/<br\s*\/?>/i', '|||', $delimited);
                            $partsArray = explode('|||', $delimited);
                            foreach ($partsArray as $part) {
                                $content = trim(strip_tags($part));
                                if ($content) $rawItems[] = $content;
                            }
                        }

                        $items = [];
                        foreach ($rawItems as $item) {
                            $c = preg_replace('/^[•\-\*\s✓:·]+/', '', $item);
                            $c = trim($c);
                            if ($c) {
                                $c = mb_strtoupper(mb_substr($c, 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($c, 1, null, 'UTF-8');
                                if (strlen($c) > 3) {
                                    if (strpos($c, ':') !== false) {
                                        $itemParts = explode(':', $c, 2);
                                        $items[] = [
                                            'type' => 'pair',
                                            'label' => $cleanText($itemParts[0]),
                                            'value' => $cleanText($itemParts[1])
                                        ];
                                    } else {
                                        $items[] = [
                                            'type' => 'list_item',
                                            'content' => $cleanText($c)
                                        ];
                                    }
                                }
                            }
                        }

                        if (count($items) > 0) {
                            $sections[$headingText] = $items;
                        }
                    }

                    $sections = array_filter($sections, function($items) {
                        return count($items) > 0;
                    });
                } catch (\Exception $e) {
                    \Log::error('Error parsing description for PDF: ' . $e->getMessage());
                }
            }

            // Build dynamic product detail URL
            $clientBaseUrl = env('CLIENT_BASE_URL', 'https://al-saadi-shop.example.com');
            $productUrl = $request->input('product_url') ?: $clientBaseUrl;

            $qrCodeBase64 = null;
            if (
                !$hideQr
                && extension_loaded('gd')
                && class_exists(\chillerlan\QRCode\QROptions::class)
                && class_exists(\chillerlan\QRCode\QRCode::class)
            ) {
                try {
                    $qrOptions = new \chillerlan\QRCode\QROptions([
                        'outputInterface' => \chillerlan\QRCode\Output\QRGdImagePNG::class,
                        'outputBase64'  => true,
                        'scale'         => 5,
                        'addQuietzone'  => true,
                        'quietzoneSize' => 1,
                    ]);
                    $qrCodeBase64 = (new \chillerlan\QRCode\QRCode($qrOptions))->render($productUrl);
                } catch (\Throwable $e) {
                    \Log::warning('QR code generation failed for product PDF: ' . $e->getMessage());
                }
            }

            // Reshaping Arabic text
            $arPhpPath = base_path('vendor/khaled.alshamaa/ar-php/src/Arabic.php');
            $arabicLine1 = 'الابداع الرقمي لتجارة وخدمات تكنولوجيا المعلومات';
            $arabicLine2 = 'شارع وصفي التل - مجمع 26 , عمان';
            $arabicFooter = 'شارع وصفي التل - مجمع 26, عمان';
            
            if (file_exists($arPhpPath)) {
                require_once $arPhpPath;
                if (class_exists('\ArPHP\I18N\Arabic')) {
                    $arabic = new \ArPHP\I18N\Arabic();
                    $arabicLine1 = $arabic->utf8Glyphs($arabicLine1);
                    $arabicLine2 = $arabic->utf8Glyphs($arabicLine2);
                    $arabicFooter = $arabic->utf8Glyphs($arabicFooter);
                }
            }

            $formattedPrice = null;
            $formattedOriginalPrice = null;
            if (!$hidePrice) {
                $currency = 'JOD';
                $setting = Setting::first();
                if ($setting && $setting->currency) {
                    $currency = $setting->currency;
                }
                if ($priceVal > 0) {
                    $formattedPrice = number_format((double)$priceVal, 2) . ' ' . $currency;
                }
                if ($originalPriceVal > 0) {
                    $formattedOriginalPrice = number_format((double)$originalPriceVal, 2) . ' ' . $currency;
                }
            }

            $pdfData = [
                'product'        => $product,
                'product_image'  => $productImageBase64,
                'logo'           => $logoBase64,
                'brand_logo'     => $brandLogoBase64,
                'product_url'    => $productUrl,
                'sections'       => $sections,
                'gallery_images' => $galleryImages,
                'arabic_line1'   => $arabicLine1,
                'arabic_line2'   => $arabicLine2,
                'arabic_footer'  => $arabicFooter,
                'price'          => $formattedPrice,
                'original_price' => $formattedOriginalPrice,
                'qr_code'        => $qrCodeBase64,
                'pdf_date'       => now()->format('d M Y'),
            ];

            $qrTempPath = null;
            if ($qrCodeBase64 && preg_match('#^data:image/png;base64,(.+)$#', $qrCodeBase64, $qrMatches)) {
                $qrTempPath = storage_path('app/pdf_qr_datasheet_' . uniqid('', true) . '.png');
                file_put_contents($qrTempPath, base64_decode($qrMatches[1]));
            }

            $footerUrl  = $productUrl;
            $footerDate = now()->format('d M Y');

            $pageMarginX       = 26;
            $pageBottomInset   = 14;
            $footerBlockHeight = 52;

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.product_info', $pdfData);
            $pdf->setCallbacks([
                [
                    'event' => 'end_document',
                    'f' => function (int $pageNumber, int $pageCount, $canvas, $fontMetrics) use ($footerUrl, $footerDate, $qrTempPath, $pageMarginX, $pageBottomInset, $footerBlockHeight, $hideLink, $hideQr) {
                        if ($pageNumber !== 1) {
                            return;
                        }

                        $pageWidth  = $canvas->get_width();
                        $pageHeight = $canvas->get_height();
                        $footerTop  = $pageHeight - $pageBottomInset - $footerBlockHeight;

                        $canvas->page_line($pageMarginX, $footerTop, $pageWidth - $pageMarginX, $footerTop, [0.87, 0.87, 0.87], 0.5);

                        $font = $fontMetrics->getFont('tahoma', 'normal')
                            ?? $fontMetrics->getFont('dejavu sans', 'normal');

                        if (!$font) {
                            return;
                        }

                        if (!$hideLink) {
                            $urlSize   = 9;
                            $urlWidth  = $fontMetrics->getTextWidth($footerUrl, $font, $urlSize);
                            $canvas->page_text(($pageWidth - $urlWidth) / 2, $footerTop + 11, $footerUrl, $font, $urlSize, [0.1, 0.23, 0.42]);
                        }

                        $dateSize  = 8;
                        $dateWidth = $fontMetrics->getTextWidth($footerDate, $font, $dateSize);
                        $canvas->page_text(($pageWidth - $dateWidth) / 2, $footerTop + 23, $footerDate, $font, $dateSize, [0, 0, 0]);

                        if (!$hideQr && $qrTempPath && file_exists($qrTempPath)) {
                            $qrSize = 38;
                            $canvas->image($qrTempPath, $pageWidth - $pageMarginX - $qrSize, $footerTop + 4, $qrSize, $qrSize);
                        }
                    },
                ],
            ]);

            $sanitizedTitle = \Illuminate\Support\Str::slug($title);
            $filename = "datasheet-{$sanitizedTitle}.pdf";

            try {
                return $pdf->download($filename);
            } finally {
                if ($qrTempPath && file_exists($qrTempPath)) {
                    @unlink($qrTempPath);
                }
            }

        } catch (\Throwable $e) {
            \Log::error('Datasheet PDF generation failed: ' . $e->getMessage(), [
                'trace'      => $e->getTraceAsString(),
            ]);

            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
}
