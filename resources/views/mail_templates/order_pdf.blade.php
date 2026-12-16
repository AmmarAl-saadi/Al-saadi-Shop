@php
    ini_set('pcre.backtrack_limit', 5000000);
    $subtotalVal = (double)($order->calculated_price['subtotal'] ?? 0);
    $priceBeforeTaxVal = $subtotalVal / 1.16;
    $price_before_tax = number_format($priceBeforeTaxVal, 2, '.', '');
    $tax_amount = number_format($subtotalVal - (double)$price_before_tax, 2, '.', '');
@endphp
<!DOCTYPE html>
<html lang="{{ $lang }}">
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $order->order }}</title>
    <style>
        @font-face {
            font-family: 'notosans';
            src: url({{ storage_path('fonts/NotoSans-Regular.ttf') }}) format('truetype');
        }

        body {
            font-family: 'notosans', sans-serif;
            font-size: 11.5px;
            color: #333;
            margin: 0;
            padding: 0;
            line-height: 1.3;
        }

        .container {
            padding: 15px 25px;
        }

        .header-table {
            width: 100%;
            margin-bottom: 15px;
        }

        .logo {
            height: 55px;
            width: auto;
        }

        .product-img {
            width: 50px;
            height: 50px;
            object-fit: contain;
            border: 1px solid #f0f0f0;
        }

        .invoice-title {
            font-size: 22px;
            font-weight: bold;
            color: #333;
            text-align: right;
            margin: 0;
        }

        .invoice-details-table {
            float: right;
            border-collapse: collapse;
        }

        .invoice-details-table td {
            padding: 1px 0 1px 20px;
            font-size: 11px;
        }

        .info-section {
            width: 100%;
            margin-bottom: 15px;
            border-collapse: collapse;
        }

        .info-header {
            background-color: #555;
            color: #fff;
            padding: 6px 10px;
            font-weight: bold;
            text-align: left;
            font-size: 12px;
        }

        .info-body {
            border: 1px solid #ddd;
            padding: 10px;
            vertical-align: top;
            width: 50%;
            line-height: 1.5;
        }

        .product-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .product-table th {
            background-color: #555;
            color: #fff;
            padding: 8px;
            text-align: left;
            font-size: 11.5px;
            font-weight: normal;
        }

        .product-table td {
            padding: 8px;
            border-bottom: 1px solid #eee;
            font-size: 11px;
            vertical-align: middle;
        }

        .product-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .summary-container {
            width: 100%;
            margin-top: 5px;
        }

        .status-box {
            border: 1px solid #ddd;
            padding: 10px;
            width: 32%;
            float: left;
            min-height: 80px;
        }

        .summary-box {
            width: 60%;
            float: right;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
        }

        .summary-table td {
            padding: 5px 10px;
            border: 1px solid #eee;
            font-size: 11.5px;
        }

        .summary-table .label {
            background-color: #fcfcfc;
            width: 60%;
        }

        .summary-table .value {
            text-align: left;
            font-weight: bold;
            width: 40%;
        }

        .summary-table .total-row td {
            font-weight: bold;
            font-size: 13px;
            background-color: #f9f9f9;
        }

        .footer {
            margin-top: 40px;
            clear: both;
        }

        .signature-section {
            float: right;
            width: 250px;
            text-align: center;
        }

        .signature-box {
            border: 1px solid #486FF0;
            padding: 8px;
            margin-bottom: 5px;
        }

        .signature-box img {
            height: 30px;
            width: auto;
        }

        .terms-section {
            margin-top: 30px;
            clear: both;
            border-top: 1px solid #eee;
            padding-top: 15px;
        }

        .terms-section h5 {
            margin: 0 0 8px 0;
            color: #000;
            font-size: 13px;
            font-weight: bold;
        }

        .terms-list {
            padding-left: 15px;
            margin: 0;
            font-size: 10.5px;
            color: #333;
        }

        .terms-list li {
            margin-bottom: 5px;
        }

        .rtl {
            direction: rtl;
            text-align: right;
        }
        
        .rtl .product-table th, .rtl .product-table td, .rtl .info-header {
            text-align: right;
        }
        
        .rtl .invoice-title {
            text-align: left;
        }
        
        .rtl .invoice-details-table {
            float: left;
        }

        .rtl .invoice-details-table td {
            padding: 1px 20px 1px 0;
        }
        
        .rtl .summary-box {
            float: left;
        }
        
        .rtl .status-box {
            float: right;
        }
        
        .rtl .signature-section {
            float: left;
        }
    </style>
</head>
<body class="{{ $lang == 'ar' ? 'rtl' : '' }}">
    <div class="container">
        <!-- Header -->
        <table class="header-table">
            <tr>
                <td style="width: 50%; vertical-align: top;">
                    @php
                        $logoPath = public_path('images/logo.png');
                        $logoBase64 = '';
                        if (file_exists($logoPath)) {
                            $logoData = file_get_contents($logoPath);
                            $logoBase64 = base64_encode($logoData);
                        } else {
                            $logoBase64 = $setting->logo_base64;
                        }
                    @endphp
                    <img class="logo" src="data:image/png;base64,{{ $logoBase64 }}" alt="Logo">
                </td>
                <td style="width: 50%; vertical-align: top;">
                    <div style="height: 25px;"></div> <!-- Spacer -->
                    <table class="invoice-details-table">
                        <tr>
                            <td style="color: #555;">Invoice</td>
                            <td style="font-weight: bold;">#{{ $order->order }}</td>
                        </tr>
                        <tr>
                            <td style="color: #555;">Invoice Date</td>
                            <td>{{ $order->created }}</td>
                        </tr>
                        <tr>
                            <td style="color: #555;">Due Date</td>
                            <td>{{ $order->created }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <!-- Info Sections -->
        <table class="info-section">
            <thead>
                <tr>
                    <th class="info-header" style="width: 48%;">Our Info</th>
                    <td style="width: 4%;"></td>
                    <th class="info-header" style="width: 48%;">Customer</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="info-body">
                        <strong>Digital Creativity for IT Trade and Services</strong><br>
                        Gardens, Wasfi Al-Tal St.<br>
                        Building NO. 26<br>
                        Phone: +962 7 8268 3333<br>
                        Email: ammar.bzns@outlook.com
                    </td>
                    <td></td>
                    <td class="info-body">
                        <strong>{{ $order->address->name }}</strong><br>
                        @php
                            $cleanedAddress = str_replace([', NA', ',NA', 'NA', ', AM, JO', 'AM, JO', ', JO', ', AM'], '', $order->formatted_address);
                        @endphp
                        {{ $cleanedAddress }}<br>
                        @if($order->user)
                            Email: {{ $order->user->email }}
                        @elseif($order->guest_user)
                            Email: {{ $order->guest_user->email }}
                        @endif
                        <br>Phone: {{ $order->address->phone }}
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Product Table -->
        <table class="product-table">
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 10%; text-align: center;">Image</th>
                    <th style="width: 52%;">Description</th>
                    <th style="width: 12%;">Price</th>
                    <th style="width: 6%; text-align: center;">Qty</th>
                    <th style="width: 15%;">SubTotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->ordered_products as $index => $op)
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td style="text-align: center;">
                            @php
                                $imgBase64 = null;
                                $filename = $op->product->image ?? null;
                                if ($filename) {
                                    $paths = [
                                        public_path('uploads/' . $filename),
                                        base_path('uploads/' . $filename),
                                        base_path('../uploads/' . $filename),
                                    ];
                                    $foundPath = null;
                                    foreach ($paths as $p) {
                                        if (file_exists($p)) {
                                            $foundPath = $p;
                                            break;
                                        }
                                    }
                                    if ($foundPath) {
                                        $imgData = base64_encode(file_get_contents($foundPath));
                                        $mime = null;
                                        if (function_exists('mime_content_type')) {
                                            $mime = mime_content_type($foundPath);
                                        } elseif (function_exists('getimagesize')) {
                                            $imgInfo = getimagesize($foundPath);
                                            $mime = $imgInfo['mime'] ?? null;
                                        }
                                        if (!$mime) {
                                            $extension = strtolower(pathinfo($foundPath, PATHINFO_EXTENSION));
                                            $mime = 'image/' . ($extension === 'jpg' ? 'jpeg' : $extension);
                                        }
                                        $imgBase64 = 'data:' . $mime . ';base64,' . $imgData;
                                    }
                                }
                            @endphp
                            @if($imgBase64)
                                <img src="{{ $imgBase64 }}" class="product-img" alt="Product">
                            @else
                                <div style="color: #ccc; font-size: 9px;">No Image</div>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $op->product->title }}</strong>
                            @php $attr = \App\Models\Helper\MailHelper::generatingAttribute($op); @endphp
                            @if($attr)
                                <br><small style="color: #777;">{{ $attr }}</small>
                            @endif
                        </td>
                        <td>{{ $setting->currency_icon }}{{ number_format($op->selling, 2) }}</td>
                        <td style="text-align: center;">{{ $op->quantity }}</td>
                        <td>{{ $setting->currency_icon }}{{ number_format($op->selling * $op->quantity, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Summary Section -->
        <div class="summary-container">
            <div class="status-box">
                <h4 style="margin: 0 0 8px 0; font-size: 14px; color: #333;">Status: Due</h4>
                <p style="margin: 4px 0;">Total Amount: {{ $setting->currency_icon }}{{ number_format($order->calculated_price['total_price'], 2) }}</p>
                <p style="margin: 4px 0;">Paid Amount: {{ $setting->currency_icon }}{{ $order->payment_done ? number_format($order->calculated_price['total_price'], 2) : '0.00' }}</p>
            </div>

            <div class="summary-box">
                <table class="summary-table">
                    <tr>
                        <td class="label">Summary</td>
                        <td class="value"></td>
                    </tr>
                    <tr>
                        <td class="label">SubTotal:</td>
                        <td class="value">{{ $setting->currency_icon }}{{ $price_before_tax }}</td>
                    </tr>
                    <tr>
                        <td class="label">Tax (16%):</td>
                        <td class="value" style="font-weight: normal; color: #555;">{{ $setting->currency_icon }}{{ $tax_amount }}</td>
                    </tr>
                    <tr class="total-row">
                        <td class="label">Balance Due:</td>
                        <td class="value">{{ $setting->currency_icon }}{{ $order->payment_done ? '0.00' : number_format($order->calculated_price['total_price'], 2) }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div style="clear: both; height: 1px;"></div>

        <!-- Signature Section -->
        <div class="footer">
            <div class="signature-section">
                <p style="margin-bottom: 4px; font-size: 12px;">Authorized person</p>
                <div class="signature-box">
                    <img class="logo" src="data:image/png;base64,{{ $logoBase64 }}" alt="Ammar Al-Saadi">
                </div>
            </div>
        </div>

        <div style="clear: both;"></div>

        <!-- Terms -->
        <div class="terms-section">
            <h5>Terms:</h5>
            <p style="margin-bottom: 4px; font-weight: bold; font-size: 11px;">Payment Terms:</p>
            <ol class="terms-list">
                <li>The invoice is due for payment within two (5) days from its issue date.</li>
                <li>Payment can be made via:
                    <ul style="list-style: square; padding-left: 15px; margin-top: 3px;">
                        <li>Cash, Check, or Bank transfer to Cliq: [AL-SAADI SHOP].</li>
                    </ul>
                </li>
            </ol>
            
            <h5 style="margin-top: 15px;">Warranty Terms:</h5>
            <ol class="terms-list">
                <li>The product is covered by a twelve (12) month warranty against manufacturing defects.</li>
                <li>The warranty does not cover damages caused by misuse or external factors (e.g., natural disasters).</li>
            </ol>
        </div>
        
        <div style="text-align: right; margin-top: 20px; font-size: 10px; color: #999;">
            1/1 #{{ $order->order }}
        </div>
    </div>
</body>
</html>
