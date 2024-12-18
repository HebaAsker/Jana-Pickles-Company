<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فاتورة مبيعات</title>
    <style>
        /* Global styling */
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
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 5px;
            color: #2c3e50;
        }

        .header p {
            margin: 2px;
            font-size: 14px;
            color: #555;
        }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #fafafa;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th {
            background-color: #2c3e50;
            color: white;
            text-align: center;
            padding: 10px;
            font-size: 14px;
        }

        td {
            text-align: center;
            padding: 10px;
            font-size: 13px;
        }

        .sub-header th {
            background-color: #34495e;
            color: #ecf0f1;
            padding: 8px;
            font-size: 12px;
        }

        /* Footer Styling */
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
            <h2>شركة جنا للزيتون والمواد الغذائية</h2>
            <p>المحلة الكبيرة - كفر فيلة</p>
            <p><strong>فاتورة مبيعات</strong></p>
            <p>التاريخ: {{ $invoice->created_at->format('d / m / Y') }}</p>
        </div>

        <!-- Table -->
        <div class="table-container">
            <table>
                <!-- Table Headers -->
                <thead>
                    <tr>
                        <th rowspan="2">مسلسل</th>
                        <th rowspan="2">الفئة</th>
                        <th rowspan="2">الصنف</th>
                        <th rowspan="2">الكمية</th>
                        <th colspan="2">السعر للقطعة</th>
                        <th colspan="2">الإجمالي</th>
                    </tr>
                    <tr class="sub-header">
                        <th>جنيه</th>
                        <th>قرش</th>
                        <th>جنيه</th>
                        <th>قرش</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoice->products as $index => $product)
                        <tr>
                            <!-- Serial Number -->
                            <td>{{ $index + 1 }}</td> 
                            
                            <!-- Category Name -->
                            <td>{{ $product->category->name ?? 'N/A' }}</td>
                            
                            <!-- Product Name -->
                            <td>{{ $product->name }}</td>
                            
                            <!-- Quantity -->
                            <td>{{ $product->pivot->quantity }}</td> 
                            
                            <!-- Price per Unit -->
                            <td>{{ floor($product->pivot->price) }}</td> 
                            <td>{{ number_format(($product->pivot->price - floor($product->pivot->price)) * 100, 0) }}</td>
                            
                            <!-- Total Price -->
                            <td>{{ floor($product->pivot->quantity * $product->pivot->price) }}</td>
                            <td>{{ number_format(($product->pivot->quantity * $product->pivot->price - floor($product->pivot->quantity * $product->pivot->price)) * 100, 0) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
        </div>

        <!-- Footer -->
        <div class="footer">
            <span>الحسابات</span>
            <span>المراجعة</span>
            <span>المستلم</span>
        </div>
    </div>
</body>
</html>
