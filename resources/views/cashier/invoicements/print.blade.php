<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فاتورة مبيعات</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 20px;
            direction: rtl;
            background-color: #f9f9f9;
            color: #333;
        }

        .invoice {
            max-width: 900px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .header .logo img {
            width: 110px;
            height: auto;
        }

        .header .company-details-center {
            text-align: center;
            flex-grow: 1;
        }

        .header .company-details-center h2 {
            margin: 0;
            color: #2c3e50;
            margin-bottom: 12px;
        }

        .header .company-details-center p {
            margin: 2px;
            font-size: 14px;
            color: #555;
        }

        .header .company-details-right p {
            line-height: 6px;
            font-size: 13px;
        }

        .header b {
            font-size: 18px;
        }

        .info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 16px;
            text-align: left;
            margin-top: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th {
            background-color: #2c3e50;
            color: white;
            text-align: center;
            padding: 10px;
        }

        td {
            text-align: center;
            padding: 10px;
        }

        .footer {
            margin-top: 30px;
            display: flex;
            justify-content: space-around;
            font-size: 14px;
            color: #555;
        }

        .footer span {
            border-top: 1px solid #ddd;
            padding-top: 5px;
            display: inline-block;
            width: 30%;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="invoice">
        <!-- Header -->
        <div class="header">
            <div class="logo">
                <img src="{{ asset('logo.jpeg') }}" alt="لوجو الشركة">
            </div>
            <div class="company-details-center">
                <h2>شركة جنا للزيتون والمواد الغذائية</h2>
                <b>فاتورة مبيعات</b>
                <p><b>رقم</b> : {{ $invoice->number }}</p>
            </div>
            <div class="company-details-right">
                <b>المحلة الكبرى - كفر فيلة</b>
                <p>السجل التجاري: 123456789</p>
                <p>بطاقة ضريبية: 716/118/076</p>
                <p>رقم التسجيل الضريبي: 716/118/076</p>
                <p>رقم الهاتف: 0123456789</p>
            </div>
        </div>

        <!-- Invoice Info -->
        <div class="info">
            <p> <b>مطلوب من السيد</b> : {{ $invoice->customer_name }}</p>
            <p> <b>التاريخ</b> : {{ $invoice->created_at->format('d / m / Y') }}</p>
        </div>

        <!-- Table -->
        <table>
            <thead>
                <tr>
                    <th rowspan="2">مسلسل</th>
                    <th rowspan="2">الفئة</th>
                    <th rowspan="2">الصنف</th>
                    <th rowspan="2">الكمية</th>
                    <th colspan="2">السعر للقطعة</th>
                    <th colspan="2">الإجمالي</th>
                </tr>
                <tr>
                    <th>جنيه</th>
                    <th>قرش</th>
                    <th>جنيه</th>
                    <th>قرش</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invoice->products as $index => $product)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $product->category->name ?? 'N/A' }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->pivot->quantity }}</td>
                    <td>{{ floor($product->pivot->price) }}</td>
                    <td>{{ number_format(($product->pivot->price - floor($product->pivot->price)) * 100, 0) }}</td>
                    <td>{{ floor($product->pivot->quantity * $product->pivot->price) }}</td>
                    <td>{{ number_format(($product->pivot->quantity * $product->pivot->price - floor($product->pivot->quantity * $product->pivot->price)) * 100, 0) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Footer -->
        <div class="footer">
            <span>الحسابات</span>
            <span>المراجعة</span>
            <span>المستلم</span>
        </div>
    </div>
</body>
</html>
