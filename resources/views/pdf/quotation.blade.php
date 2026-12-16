@php
    $quoteDate = date('Y-m-d');
    $validUntil = date('Y-m-d', strtotime('+30 days'));
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Quotation #{{ $quotation_number }}</title>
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
            vertical-align: top;
        }

        .product-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .summary-container {
            width: 100%;
            margin-top: 5px;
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
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <table class="header-table">
            <tr>
                <td style="width: 50%; vertical-align: top;">
                    @if($logo)
                        <img class="logo" src="{{ $logo }}" alt="Logo">
                    @else
                        <div style="font-size: 24px; font-weight: 900; color: #0A3D91; font-style: italic;">DIGITAL CREATIVITY</div>
                        <div style="font-size: 12px; font-weight: bold; color: #333; letter-spacing: 2px;">TECH SHOP</div>
                    @endif
                </td>
                <td style="width: 50%; vertical-align: top;">
                    <div style="height: 15px;"></div> <!-- Spacer -->
                    <table class="invoice-details-table">
                        <tr>
                            <td style="color: #555; text-align: left; padding-right: 15px;">Quotation</td>
                            <td style="font-weight: bold; text-align: left;">#{{ $quotation_number }}</td>
                        </tr>
                        <tr>
                            <td style="color: #555; text-align: left; padding-right: 15px;">Date</td>
                            <td style="text-align: left;">{{ $quoteDate }}</td>
                        </tr>
                        <tr>
                            <td style="color: #555; text-align: left; padding-right: 15px;">Valid Until</td>
                            <td style="text-align: left;">{{ $validUntil }}</td>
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
                        <strong>{{ $name }}</strong><br>
                        Company: {{ $company ?: 'NA' }}<br>
                        @if(!empty($email))
                            Email: {{ $email }}<br>
                        @endif
                        @if(!empty($phone))
                            Phone: {{ $phone }}
                        @endif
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
                @if(isset($items) && count($items) > 0)
                    @foreach($items as $index => $item)
                        <tr>
                            <td style="text-align: center;">{{ $index + 1 }}</td>
                            <td style="text-align: center;">
                                @if(isset($item['product_image']) && $item['product_image'])
                                    <img src="{{ $item['product_image'] }}" class="product-img" alt="Product">
                                @else
                                    <div style="color: #ccc; font-size: 9px;">No Image</div>
                                @endif
                            </td>
                            <td>
                                @if(isset($item['product_id']) && $item['product_id'] > 0)
                                    <a href="{{ $client_base_url }}/{{ $item['category_slug'] ?? 'product' }}/product/{{ $item['product_id'] }}" style="color: #000; text-decoration: none; font-weight: bold;">
                                        {{ $item['product_title'] }}
                                    </a>
                                @else
                                    <strong style="color: #000;">{{ $item['product_title'] }}</strong>
                                @endif
                                @if(!empty($item['description']))
                                    <div style="font-size: 10px; color: #555; margin-top: 4px; line-height: 1.4; white-space: pre-line;">{{ $item['description'] }}</div>
                                @endif
                            </td>
                            <td>JOD {{ number_format((double)$item['product_price'], 2) }}</td>
                            <td style="text-align: center;">{{ $item['quantity'] }}</td>
                            <td>JOD {{ number_format((double)$item['total_price'], 2) }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td style="text-align: center;">1</td>
                        <td style="text-align: center;">
                            @if($product_image)
                                <img src="{{ $product_image }}" class="product-img" alt="Product">
                            @else
                                <div style="color: #ccc; font-size: 9px;">No Image</div>
                            @endif
                        </td>
                        <td>
                            @if(isset($product_id) && $product_id > 0)
                                <a href="{{ $client_base_url }}/{{ $category_slug ?? 'product' }}/product/{{ $product_id }}" style="color: #000; text-decoration: none; font-weight: bold;">
                                    {{ $product_title }}
                                </a>
                            @else
                                <strong style="color: #000;">{{ $product_title }}</strong>
                            @endif
                        </td>
                        <td>JOD {{ number_format((double)$product_price, 2) }}</td>
                        <td style="text-align: center;">{{ $quantity }}</td>
                        <td>JOD {{ number_format((double)$total_price, 2) }}</td>
                    </tr>
                @endif
            </tbody>
        </table>

        <!-- Summary Section -->
        <div class="summary-container">
            <div class="summary-box">
                <table class="summary-table">
                    <tr>
                        <td class="label">Summary</td>
                        <td class="value"></td>
                    </tr>
                    <tr>
                        <td class="label">SubTotal:</td>
                        <td class="value">JOD {{ number_format((double)$price_before_tax, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="label">Tax (16%):</td>
                        <td class="value" style="font-weight: normal; color: #555;">JOD {{ number_format((double)$tax_amount, 2) }}</td>
                    </tr>
                    <tr class="total-row">
                        <td class="label">Grand Total:</td>
                        <td class="value">JOD {{ number_format((double)$total_price, 2) }}</td>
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
                    @if($logo)
                        <img class="logo" src="{{ $logo }}" alt="Ammar Al-Saadi">
                    @else
                        <div style="font-size: 10px; font-weight: bold; color: #0A3D91;">DIGITAL CREATIVITY</div>
                    @endif
                </div>
            </div>
        </div>

        <div style="clear: both;"></div>

        <!-- Terms -->
        <div class="terms-section">
            <h5>Terms:</h5>
            <p style="margin-bottom: 4px; font-weight: bold; font-size: 11px;">Payment Terms:</p>
            <ol class="terms-list">
                <li>The quotation is valid for payment within five (5) days from its issue date.</li>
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
            1/1 #{{ $quotation_number }}
        </div>
    </div>
</body>
</html>
