<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>فاتورة مبيعات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Set up A4 paper dimensions for printing */

        /* General Styles for A4 Printing */
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #fff;
        }

        .container {
            width: 100%;
            margin: 0;
        }



        table {
            border-collapse: collapse;
            table-layout: fixed;
            width: 100%;

        }

        th,
        td {
            border: 1px solid #a0a0a0;
            padding: 8px;
        }
        .invoice-header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #ddd;
            padding-bottom: 15px;
        }
        .invoice-table th,
        .invoice-table td {
            text-align: center;
            vertical-align: middle;
        }
        .signature-section p {
            border-top: 1px solid #000;
            margin-top: 30px;
            padding-top: 5px;
        }
        .company-logo {
            max-width: 120px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container my-4">
        <!-- Header Section -->
        <div class="invoice-header">
            <div class="row align-items-center">
                <!-- Right Section -->
                <div class="col-4 text-right">
                    <h1 class="font-weight-bold" style="font-size: 96px">{{$invoice->company_name}}</h1>
                    <h3 class="font-weight-bold"> للزيتون والمواد الغذائية</h3>
                    <p style="margin-bottom:20%;">{{  $clinicInformation->address ?? 'المحلة الكبرى - كفر فيالة' }}</p>
                    <p style="font-size:24px "><b>مطلوب من السيد</b>: {{ $invoice->client->name }}</p>
                </div>
                <!-- Center Section -->
                <div class="col-4 text-center">
                    <h4 class="font-weight-bold">فاتورة مبيعات</h4>
                    <p><b>فاتورة رقم</b>: {{ $invoice->id }}</p>
                    <p>{{ $invoice->created_at->format('d / m / Y') }}</p>
                </div>
                <!-- Left Section -->
                <div class="col-4 text-left">
                    <img src="{{ asset('assets/logo.jpeg') }}" alt="لوجو الشركة" class="company-logo img-fluid rounded">
                    <p>السجل التجاري : 42371</p>
                    <p>بطاقة ضريبية : 716/118/076</p>
                    <p>رقم التسجيل الضريبي : 716/118/076</p>
                    <p>رقم قيد الصادرات : 716/118/076</p>
                    <p class="mb-1">رقم الهاتف : {{  $clinicInformation->phone_number ?? '01101506007' }}</p>
                </div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="table-responsive">
            <table class="table table-bordered invoice-table">
                <thead class="thead-light">
                    <tr>
                        <th rowspan="2">مسلسل</th>
                        <th rowspan="2">الفئة</th>
                        <th rowspan="2">السعة</th>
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
                    @php
                        $total_ginaih = 0;
                        $total_geresh = 0;
                        $total_ginaih_total = 0;
                        $total_geresh_total = 0;
                    @endphp

                    @foreach ($invoice->products as $index => $product)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $product->category->name }}</td>
                        <td>{{ $product->subcategory->capacity }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->pivot->quantity }}</td>
                        <td>{{ floor($product->pivot->price) }}</td>
                        <td>{{ number_format(($product->pivot->price - floor($product->pivot->price)) * 100, 0) }}</td>
                        <td>{{ floor($product->pivot->quantity * $product->pivot->price) }}</td>
                        <td>{{ number_format(($product->pivot->quantity * $product->pivot->price - floor($product->pivot->quantity * $product->pivot->price)) * 100, 0) }}</td>
                    </tr>

                    @php
                        $total_ginaih += floor($product->pivot->quantity * $product->pivot->price);
                        $total_geresh += number_format(($product->pivot->quantity * $product->pivot->price - floor($product->pivot->quantity * $product->pivot->price)) * 100, 0);
                        $total_ginaih_total += floor($product->pivot->price) * $product->pivot->quantity;
                        $total_geresh_total += number_format(($product->pivot->price - floor($product->pivot->price)) * 100, 0) * $product->pivot->quantity;
                    @endphp
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="7" class="text-center">الإجمالي</td>
                        <td>{{ floor($total_ginaih_total) }}</td>
                        <td>{{ number_format($total_geresh_total, 0) }}</td>

                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Footer Section -->
        <div class="row signature-section mt-5">
            <div class="col-4 text-center">
                <p>الحسابات</p>
            </div>
            <div class="col-4 text-center">
                <p>المراجعة</p>
            </div>
            <div class="col-4 text-center">
                <p>المستلم</p>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
