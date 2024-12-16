@extends('admin.master')

@section('title', __('keywords.product.product_details'))

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12">
            <h2>{{ __('keywords.product.product_details') }}</h2>
            <div class="card shadow">
                <div class="card-body">
                    <div class="mb-4">
                        <h3>{{ __('keywords.product.name') }}: {{ $product->name }}</h3>
                    </div>
                    <div class="mb-4">
                        <h3>{{ __('keywords.product.quantity') }}: {{ $product->quantity }}</h3>
                    </div>
                    <div class="mb-4">
                        <h3>{{ __('keywords.product.category') }}: {{ $product->category->name }}</h3>
                    </div>

                    <a href="{{ secure_url(route('admin.products.index')) }}" class="btn btn-secondary">
                        {{ __('keywords.back_to') . " " . __('keywords.product.index') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
