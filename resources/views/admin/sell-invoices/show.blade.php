@extends('admin.master')

@section('title', __('keywords.invoice.buy'))
@section('content')
    <div class="container">
        <h2>منتجات الفاتورة رقم: {{ $invoice->id }}</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>اسم المنتج</th>
                    <th>الكمية</th>
                    <th>السعر</th>
                    <th>إجمالي السعر</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invoice->products as $product)
                    <tr>
                        <td>{{ $product->product_name }}</td>
                        <td>{{ $product->quantity }}</td>
                        <td>{{ $product->price . ' ' . __('keywords.currency') }}</td>
                        <td>{{ $product->price * $product->quantity . ' ' . __('keywords.currency') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
