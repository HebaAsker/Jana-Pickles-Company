<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فاتورة مبيعات</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light text-dark">
    <div class="container my-4">
        <div class="bg-white p-4 rounded shadow-sm">
            <!-- Store Title -->
            <div class="row mb-3">
                <div class="col-12 text-center">
                    <h2 class="mb-2">شركة جنا للزيتون والمواد الغذائية</h2>
                </div>
            </div>

            <!-- Store Image and Details -->
            <div class="row mb-4">
                <div class="col-4 text-center">
                    <img class="col-8 mb-1" src="{{ asset('assets/logo.jpeg') }}" alt="لوجو الشركة">
                </div>
                <div class="col-8">
                    <p class="mb-1"><b>{{  $clinicInformation->address ?? 'المحلة الكبرى - كفر فيالة' }}</b></p>
                    <p class="mb-1">السجل التجاري : 32371</p>
                    <p class="mb-1">بطاقة ضريبية : 716/118/076</p>
                    <p class="mb-1">رقم التسجيل الضريبي : 716/118/076</p>
                    <p class="mb-1">رقم الهاتف : {{  $clinicInformation->phone_number ?? '01101506007' }}</p>
                </div>
            </div>

            <!-- Invoice Title and Info -->
            <div class="row mb-3">
                <div class="col-12 text-center">
                    <h4 class="mb-2">فاتورة مبيعات</h4>
                    <p class="mb-1"><b>فاتورة رقم</b> : {{ $invoice->id }}</p>
                </div>
            </div>

            <!-- Invoice Info -->
            <div class="row mb-3">
                <div class="col-md-6 text-md-right">
                    <p><b>مطلوب من السيد</b> : {{ $invoice->client->name }}</p>
                </div>
                <div class="col-md-6 text-md-left">
                    <p><b>التاريخ</b> : {{ $invoice->created_at->format('d / m / Y') }}</p>
                </div>
            </div>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-bordered text-center">
                    <thead class="thead">
                        <tr>
                            <th class="align-middle" rowspan="2">مسلسل</th>
                            <th class="align-middle" rowspan="2">الفئة</th>
                            <th class="align-middle" rowspan="2">الصنف</th>
                            <th class="align-middle" rowspan="2">الكمية</th>
                            <th class="align-middle" colspan="2">السعر للقطعة</th>
                            <th class="align-middle" colspan="2">الإجمالي</th>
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
            </div>

            <!-- Footer -->
            <div class="row mt-4">
                <div class="col-md-4 text-center">
                    <p class="border-top pt-2">الحسابات</p>
                </div>
                <div class="col-md-4 text-center">
                    <p class="border-top pt-2">المراجعة</p>
                </div>
                <div class="col-md-4 text-center">
                    <p class="border-top pt-2">المستلم</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
</body>
</html>
