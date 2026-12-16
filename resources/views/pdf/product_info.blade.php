<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $product->title }}</title>
    <style>
        @page {
            margin: 12pt 26pt 66pt 26pt;
        }

        body {
            font-family: tahoma, 'DejaVu Sans', Arial, sans-serif;
            font-size: 10px;
            color: #000000;
            margin: 0;
            padding: 0;
            line-height: 1.4;
        }

        /* ─── WATERMARK (all pages) ─── */
        .watermark {
            position: fixed;
            top: 25%;
            left: 0;
            width: 100%;
            opacity: 0.04;
            z-index: -1000;
        }

        /* ─── HEADER ─── */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            padding-bottom: 3px;
            border-bottom: 2px solid #1a3a6b;
            margin-bottom: 0;
        }

        .logo-img { height: 38px; width: auto; }

        .logo-text {
            font-size: 17px; font-weight: 900;
            color: #1a3a6b; letter-spacing: 1px;
        }

        .header-right-td {
            text-align: right;
            vertical-align: middle;
            width: 56%;
        }

        /* Company info block — ALL text right-aligned; Arabic lines use dir=rtl */
        .company-info {
            font-size: 7.5px;
            color: #000000;
            line-height: 1.55;
            text-align: right;
        }

        /* ─── PRODUCT NAME STRIP ─── */
        .product-name-strip {
            background-color: #1a3a6b;
            color: #ffffff;
            padding: 5px 10px 4px 10px;
            margin-top: 0;
            margin-bottom: 8px;
        }

        .product-name-strip h1 {
            font-size: 13px;
            font-weight: bold;
            margin: 0;
            line-height: 1.2;
        }

        /* ─── TOP SECTION: Image + Overview ─── */
        .top-section-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        .image-col {
            width: 36%;
            vertical-align: middle;
            padding-right: 0;
        }

        .image-col-spacer {
            width: 36%;
            padding: 0;
            font-size: 0;
            line-height: 0;
        }

        .overview-col {
            width: 64%;
            vertical-align: top;
            padding-left: 14px;
        }

        .product-img {
            max-width: 100%;
            max-height: 200px;
            height: auto;
            display: block;
            margin: 0 auto;
        }

        /* ─── BRAND + PRICE (right column, above overview) ─── */
        .brand-logo-wrap { margin-bottom: 8px; }
        .brand-logo-img  { max-height: 52px; width: auto; max-width: 180px; display: block; }

        .product-price {
            font-family: tahoma, 'DejaVu Sans', Arial, sans-serif;
            font-size: 14.6px;
            font-weight: bold;
            color: #1a3a6b;
            line-height: 1.2;
            margin: 0 0 5px 0;
        }

        .original-price {
            font-size: 9px;
            font-weight: normal;
            color: #999999;
            text-decoration: line-through;
            margin-left: 6px;
        }

        /* ─── OVERVIEW HEADING ─── */
        .overview-heading {
            font-family: tahoma, 'DejaVu Sans', Arial, sans-serif;
            font-size: 16px;
            font-weight: bold;
            color: #000000;
            margin: 0 0 7px 0;
            line-height: 1.2;
        }

        /* ─── OVERVIEW HTML ─── */
        .overview-html-wrap ul { list-style-type: none; margin: 0; padding: 0; }
        .overview-html-wrap li {
            font-size: 9px;
            color: #000000;
            margin-bottom: 3px;
            line-height: 1.4;
            padding-left: 10px;
            text-indent: -10px;
        }
        .overview-html-wrap p  { font-size: 9px; color: #000000; margin: 0 0 3px 0; }

        /* ─── GALLERY STRIP (compact, no borders, no label) ─── */
        .gallery-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
            margin-top: 0;
            page-break-inside: avoid;
        }

        .gallery-td {
            vertical-align: middle;
            text-align: center;
            padding: 0 4px 0 0;
        }

        .gallery-img {
            max-width: 100%;
            max-height: 80px;
            height: auto;
            display: block;
            margin: 0 auto;
        }

        /* ─── 4-COLUMN SPEC GRID ─── */
        .spec-grid-outer {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 4px;
            page-break-inside: avoid;
        }

        .spec-col-td {
            width: 33.33%;
            vertical-align: top;
            padding-right: 12px;
        }

        .spec-col-header {
            font-size: 10px;
            font-weight: bold;
            color: #1a3a6b;
            border-bottom: 2px solid #1a3a6b;
            padding-bottom: 4px;
            margin-bottom: 8px;
        }

        .spec-bullet-item {
            display: block;
            font-size: 8.5px;
            color: #000000;
            line-height: 1.5;
            padding: 2px 0;
            border-bottom: 1px solid #eeeeee;
            padding-left: 10px;
            text-indent: -10px;
        }

        .spec-pair-label { font-weight: bold; color: #1a3a6b; }
    </style>
</head>
<body>

    <!-- ─── WATERMARK ─── -->
    @if($logo)
        <img class="watermark" src="{{ $logo }}" alt="">
    @endif

    <!-- ─── HEADER ─── -->
    <table class="header-table">
        <tr>
            <td style="vertical-align: middle;">
                @if($logo)
                    <img class="logo-img" src="{{ $logo }}" alt="Logo">
                @else
                    <div class="logo-text">DIGITAL CREATIVITY</div>
                @endif
            </td>
            <td class="header-right-td">
                <div class="company-info">
                    {{-- Arabic lines: rendered as table cells with dir=rtl so DomPDF handles bidi correctly --}}
                    <table width="100%" style="border-collapse:collapse; margin:0; padding:0;">
                        <tr>
                            <td dir="rtl" style="text-align:right; font-size:12.5px; font-weight:normal; color:#1a3a6b; padding:0; line-height:1.55;">
                                
                                <span style="font-weight:bold">{!! $arabic_line1 !!}</span>
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align:right; font-size:10px; font-weight:normal; color:#000000; padding:0; line-height:1.55;">
                                Digital Creativity for IT Trade and Services
                            </td>
                        </tr>
                        <tr>
                            <td dir="rtl" style="text-align:right; font-size:8.5px; color:#000000; padding:0; line-height:1.55;">
                                {!! $arabic_line2 !!}
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align:right; font-size:8.5px; color:#000000; padding:0; line-height:1.55;">
                                Phone: +962 78 260 4444 &nbsp;|&nbsp; +962 78 260 3333 &nbsp;|&nbsp; +962 78 268 4444 &nbsp;|&nbsp; +962 78 268 3333
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align:right; font-size:8.5px; color:#000000; padding:0; line-height:1.55;">
                                Website: www.al-saadi-shop.example.com &nbsp;&nbsp; Email: ammar.bzns@outlook.com
                            </td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </table>

    <!-- ─── PRODUCT NAME STRIP ─── -->
    <div class="product-name-strip">
        <h1>{{ $product->title }}</h1>
    </div>

    <!-- ─── MAIN: brand/price row, then image aligned with overview ─── -->
    <table class="top-section-table">
        @if($brand_logo || (isset($price) && $price))
            <tr>
                <td class="image-col-spacer">&nbsp;</td>
                <td class="overview-col">
                    @if($brand_logo)
                        <div class="brand-logo-wrap">
                            <img src="{{ $brand_logo }}" class="brand-logo-img" alt="">
                        </div>
                    @endif
                    @if(isset($price) && $price)
                        <div class="product-price">
                            {{ $price }}
                            @if(isset($original_price) && $original_price)
                                <span class="original-price">{{ $original_price }}</span>
                            @endif
                        </div>
                    @endif
                </td>
            </tr>
        @endif
        <tr>
            <td class="image-col">
                @if($product_image)
                    <img src="{{ $product_image }}" class="product-img" alt="">
                @else
                    <div style="height:140px; background:#f5f5f5; text-align:center; line-height:140px; color:#aaa; font-size:9px;">No Image</div>
                @endif
            </td>
            <td class="overview-col">
                <div class="overview-heading">Overview</div>
                @if($product->overview)
                    <div class="overview-html-wrap">{!! $product->overview !!}</div>
                @else
                    <p style="margin:0; color:#aaa; font-style:italic; font-size:9px;">No overview available.</p>
                @endif
            </td>
        </tr>
    </table>

    <!-- ─── GALLERY (compact strip, no label, no borders) ─── -->
    @if(isset($gallery_images) && count($gallery_images) > 0)
        @php
            // Calculate equal column width (max 5 images)
            $gCount = count($gallery_images);
            $gWidth = round(100 / $gCount) . '%';
        @endphp
        <table class="gallery-table">
            <tr>
                @foreach($gallery_images as $gImg)
                    <td class="gallery-td" style="width: {{ $gWidth }};">
                        <img src="{{ $gImg }}" class="gallery-img" alt="">
                    </td>
                @endforeach
            </tr>
        </table>
    @endif

    <!-- ─── 4-COLUMN SPEC GRID ─── -->
    @php
        $displaySections = [];
        if (isset($sections) && count($sections) > 0) {
            foreach ($sections as $sTitle => $sItems) {
                if (strtolower(trim($sTitle)) === 'specifications') continue;
                $hasContent = false;
                foreach ($sItems as $item) {
                    if (in_array($item['type'], ['pair','list_item','text'])) { $hasContent = true; break; }
                }
                if ($hasContent) $displaySections[$sTitle] = $sItems;
            }
        }
        $sectionChunks = array_chunk(array_keys($displaySections), 3);
    @endphp

    @if(count($displaySections) > 0)
        @foreach($sectionChunks as $chunk)
            <table class="spec-grid-outer">
                <tr>
                    @foreach($chunk as $sectionTitle)
                        @php $items = $displaySections[$sectionTitle]; @endphp
                        <td class="spec-col-td">
                            <div class="spec-col-header">{{ $sectionTitle }}</div>
                            @foreach(array_slice($items, 0, 6) as $item)
                                @if($item['type'] === 'pair')
                                    <div class="spec-bullet-item">
                                        <span style="color:#1a3a6b; font-weight:bold; margin-right:2px;">&#x2022;</span><span class="spec-pair-label">{{ $item['label'] }}:</span> {{ $item['value'] }}
                                    </div>
                                @elseif($item['type'] === 'list_item' || $item['type'] === 'text')
                                    <div class="spec-bullet-item"><span style="color:#1a3a6b; font-weight:bold; margin-right:2px;">&#x2022;</span>{{ $item['content'] }}</div>
                                @endif
                            @endforeach
                        </td>
                    @endforeach
                    @for($pad = count($chunk); $pad < 3; $pad++)
                        <td class="spec-col-td"></td>
                    @endfor
                </tr>
            </table>
            <div style="height:4px;"></div>
        @endforeach
    @endif

</body>
</html>
