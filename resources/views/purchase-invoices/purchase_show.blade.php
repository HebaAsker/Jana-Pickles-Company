@extends('admin.master')

@section('title', __('keywords.invoice.buy'))
@section('content')
    <div class="container">
        <h2>{{ __('keywords.purchase.show_title') }} {{ $invoice->id }}</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>{{ __('keywords.purchase.product_name') }}</th>
                    <th>{{ __('keywords.purchase.quantity') }}</th>
                    <th>{{ __('keywords.purchase.price') }}</th>
                    <th>{{ __('keywords.purchase.total_price') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invoice->products as $product)
                    <tr>
                        <td>{{ $product->product_name }}</td>
                        <td>{{ $product->quantity }}</td>
                        <td>{{ $product->price . ' ' . __('keywords.currency') }}</td>
                        <td>{{ ($product->price * $product->quantity) . ' ' . __('keywords.currency') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
