@extends('admin.master')

@section('title', __('keywords.index'))

@section('content')

    <!-- start .container-fluid -->
    <div class="container-fluid">
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <h2 class="text-center mt-4" style="background-color: red; color:white">منتجات شارفت على الانتهاء</h2>

        <!-- Fetch low stock products -->
        @php
            $lowStockProducts = \App\Models\Product::with(['category'])
                ->where('quantity', '<', 10)
                ->get();
        @endphp

        <!-- Cards for low stock products -->
        <div class="row mt-4">
            @if($lowStockProducts->isEmpty())
                <div class="col-12">
                    <div class="alert alert-info">{{ __('keywords.no_low_stock_products') }}</div>
                </div>
            @else
                @foreach($lowStockProducts as $product)
                    <div class="col-md-4 mb-4">
                        <div class="card text-center">
                            <div class="card-header" style="font-size: 16px; color:white">{{ $product->name }}</div>
                            <div class="card-body">
                                <h5 class="card-title">{{ __('keywords.quantity') }}: {{ $product->quantity }}</h5>
                                <a href="{{ route('admin.products.show', $product->id) }}" class="btn btn-primary">{{ __('keywords.view_details') }}</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

    </div>
    <!-- end .container-fluid -->

@endsection
