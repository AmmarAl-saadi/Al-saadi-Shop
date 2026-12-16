<html>
<head>
    <style>
        * {
            box-sizing: border-box;
        }

        body,
        html {
            margin: 0;
            padding: 0;
            border: 0;
            font-size: 100%;
            vertical-align: baseline;
            min-height: 100%;
            width: 100%;
            box-sizing: border-box;
        }

        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-weight: 400;
            color: #444;
            background-color: #ffffff;
        }

        h1, h2, h3, h4, h5, h6, p, ul, span, li, input, button {
            margin: 0;
            padding: 0;
            line-height: 1.4;
            box-sizing: border-box;
        }

        span {
            line-height: inherit;
        }

        h1, h2, h3, h4, h5, h6 {
            font-weight: inherit;
        }

        p {
            line-height: 1.8;
            font-size: 1em;
            font-weight: 400;
            color: #112211;
        }

        h1 {
            font-size: 3.5em;
        }

        h2 {
            font-size: 2.5em;
        }

        h3 {
            font-size: 1.8em;
        }

        h4 {
            font-size: 1.3em;
        }

        h5 {
            font-size: 1.1em;
        }

        h6 {
            font-size: .95em;
            letter-spacing: 1px;
            line-height: 1.6;
        }

        strong {
            font-weight: 700;
        }

        b {
            display: inline-block;
            font-weight: 500;
        }

        .f-9{
            font-size: .9em;
            color: #666
        }

        img {
            width: 100%;
            height: auto;
            object-fit: cover;
        }

        li {
            display: block;
            list-style: none;
            font-size: 1em;
        }

        i, span {
            display: inline-block;
        }

        .p-30 {
            padding: 30px;
        }

        table {
            font-family: inherit;
            border-collapse: collapse;
            width: 100%;
        }

        table tr {
            font-family: inherit;
            vertical-align: top;
        }

        table th {
            font-family: inherit;
            font-size: .9em;
            text-align: left;
        }

        .table-c tr th {
            background: #486FF0;
            color: #fff;
            text-align: left;
            font-weight: 400;
            padding: 10px;
        }

        .border-tr tr td {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        .border-tr tr:last-child td {
            border-bottom: none;
        }

        .table-c tr td {
            padding: 5px 10px;
        }

        .td-right-align tr td {
            text-align: right;
            padding: 5px 0;
        }

        .main-table tr th{
            padding: 10px;
        }

        .main-table tr td{
            padding: 15px 10px;
        }

        .footer-table tr td{
            padding: 5px 10px;
            width: auto;
        }

        .footer-table tr td:first-child{
            width: 600px;
        }

        .pb-10 {
            padding-bottom: 10px;
        }

        .mt-5 {
            margin-top: 5px;
        }

        .mt-15 {
            margin-top: 15px;
        }

        .mb-10 {
            margin-bottom: 10px;
        }

        .mb-20 {
            margin-bottom: 20px;
        }

        .mt-20 {
            margin-top: 20px;
        }

        .mtb-20 {
            margin-bottom: 20px;
            margin-top: 20px;
        }

        .btn{
            font-weight: 500;
            display: inline-block;
            border-radius: 5px;
            text-decoration: none;
            padding: 12.5px 40px;
            background: #486FF0;
            color: #fff!important;
        }
    </style>
</head>
<body>
<div style="max-width: 700px; margin: 20px auto; ">

    @yield('content')

    <div style="margin-top: 30px; padding-top: 10px; border-top: 1px solid #eee; font-size: 12px; color: #777;">
        <p>Gardens, Wasfi Al-Tal St., Building NO. 26, Amman, Jordan</p>
        <p>Phone: <a href="tel:+962782683333" style="color: #486FF0; text-decoration: none;">+962 7 8268 3333</a> | Email: ammar.bzns@outlook.com</p>
        <div style="margin-top: 15px;">
            <img src="https://al-saadi-shop.example.com/images/logo.png" style="height: 35px; width: auto;" alt="Al-Saadi Shop">
            <p style="font-size: 10px; color: #bbb; margin-top: 10px; border-top: 1px solid #f9f9f9; padding-top: 5px;">
                Order Ref: #{{ $order->order ?? 'DCT-'.time() }} | Generated at: {{ date('H:i:s d-m-Y') }}
            </p>
        </div>
    </div>

</div>
</body>
</html>

