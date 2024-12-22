<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فاتورة مبيعات</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Arial', sans-serif;
        }
        .invoice-header {
            border-bottom: 2px solid #ddd;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }
        .company-logo {
            max-width: 120px;
            margin-bottom: 10px;
        }
        .invoice-details h2, .invoice-details p {
            margin: 0;
            padding: 0;
        }
        .invoice-details h2 {
            font-size: 1.5rem;
        }
        .invoice-details p {
            font-size: 1rem;
        }
        .center-section {
            text-align: center;
        }
        .table thead th {
            background-color: #f1f1f1;
        }
        .signature-section p {
            border-top: 1px solid #000;
            margin-top: 30px;
            padding-top: 5px;
        }

        /* Adjust the spacing below the company name */
        .client-name {
            margin-top: 128px; /* Adjusted to push the client name further down */
        }

        .col-md-4.text-left p {
            margin-left: 16px; /* Adjust this value as needed */
        }
    </style>
</head>
<body>
    <div class="container my-4">
        <div class="bg-white p-4 rounded shadow-sm">
            <!-- Header Section -->
            <div class="invoice-header">
                <div class="row align-items-center">
                    <!-- Right Section -->
                    <div class="col-md-4 text-right">
                        <h2 class="font-weight-bold">شركة جنا للزيتون والمواد الغذائية</h2>
                        <p style="font-size: larger;">المحلة الكبرى - كفر فيلة</p>

                        <!-- Client Name with more spacing -->
                        <p class="client-name"><b>مطلوب من السيد</b>: {{ $invoice->client->name }}</p>
                    </div>

                    <!-- Center Section -->
                    <div class="col-md-4 center-section">
                        <h2 class="font-weight-bold">فاتورة مبيعات</h2>
                        <p><b>فاتورة رقم</b>: {{ $invoice->id }}</p>
                    </div>
                    <!-- Left Section -->
                    <div class="col-md-4 text-left">
                        <img src="logo.jpeg" alt="لوجو الشركة" class="company-logo img-fluid rounded">
                        <p>السجل التجاري: 123456789</p>
                        <p>بطاقة ضريبية: 716/118/076</p>
                        <p>رقم التسجيل الضريبي: 716/118/076</p>
                        <p>رقم الهاتف: 0123456789</p>
                        <p><b>التاريخ</b>: {{ $invoice->created_at->format('d / m / Y') }}</p>
                    </div>
                </div>
            </div>

            <!-- Table Section -->
            <div class="table-responsive">
                <table class="table table-bordered text-center">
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
                        <!-- Example Product Row -->
                        @foreach ($invoice->products as $index => $product)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $product->category }}</td>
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
            </div>

            <!-- Footer Section -->
            <div class="row signature-section mt-5">
                <div class="col-md-4 text-center">
                    <p>الحسابات</p>
                </div>
                <div class="col-md-4 text-center">
                    <p>المراجعة</p>
                </div>
                <div class="col-md-4 text-center">
                    <p>المستلم</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
</body>
</html>
