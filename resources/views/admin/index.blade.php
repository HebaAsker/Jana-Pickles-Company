@extends('admin.master')

@section('title', __('keywords.index'))

@section('content')

<div class="container-fluid">

    <!-- Session Messages -->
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

    <!-- Fetch low stock products -->
    @php
        $lowStockProducts = \App\Models\Product::with(['category'])
                            ->where('quantity', '<', 10)
                            ->get();
    @endphp

    <!-- Low Stock Products Section -->
    <div class="row mt-4">
        @if($lowStockProducts->isEmpty())
            <div class="col-12">
                <div class="alert alert-info text-center">
                    {{ __('keywords.no_low_stock_products') }}
                </div>
            </div>
        @else
            <h2 class="text-center mt-4 bg-danger text-white p-2">
                {{ __('منتجات شارفت على الانتهاء') }}
            </h2>

            @foreach($lowStockProducts as $product)
                <div class="col-md-4 mb-4">
                    <div class="card border-danger text-center">
                        <div class="card-header bg-danger text-white">
                            {{ $product->name }}
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">
                                {{ __('keywords.quantity') }}: <strong>{{ $product->quantity }}</strong>
                            </h5>
                            <a href="{{ route('admin.products.show', $product->id) }}" class="btn btn-primary">
                                {{ __('keywords.view_details') }}
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    <!-- General Cards Section -->
    <div class="row mt-4">
        <div class="col-md-4 mb-4">
            <div class="card text-center">
                <div class="card-header bg-secondary text-white">{{ __('keywords.sidebar.clients') }}</div>
                <div class="card-body">
                    <h5 class="card-title">{{ __('keywords.client.index') }}</h5>
                    <a href="{{ route('admin.client.index') }}" class="btn btn-primary">
                        {{ __('keywords.client.index') }}
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card text-center">
                <div class="card-header bg-secondary text-white">{{ __('keywords.sidebar.employees') }}</div>
                <div class="card-body">
                    <h5 class="card-title">{{ __('keywords.employee.index') }}</h5>
                    <a href="{{ route('admin.employees.index') }}" class="btn btn-primary">
                        {{ __('keywords.employee.index') }}
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card text-center">
                <div class="card-header bg-secondary text-white">{{ __('keywords.sidebar.products') }}</div>
                <div class="card-body">
                    <h5 class="card-title">{{ __('keywords.product.index') }}</h5>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-primary">
                        {{ __('keywords.product.index') }}
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card text-center">
                <div class="card-header bg-secondary text-white">{{ __('keywords.sidebar.invoices') }}</div>
                <div class="card-body">
                    <h5 class="card-title">{{ __('keywords.invoice.invoice_details') }}</h5>
                    <a href="{{ route('admin.invoices.sell.index') }}" class="btn btn-primary">
                        {{ __('keywords.invoice.invoice_details') }}
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card text-center">
                <div class="card-header bg-secondary text-white">{{ __('keywords.sidebar.expenses') }}</div>
                <div class="card-body">
                    <h5 class="card-title">{{ __('keywords.expense.index') }}</h5>
                    <a href="{{ route('admin.expenses.index') }}" class="btn btn-primary">
                        {{ __('keywords.expense.index') }}
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card text-center">
                <div class="card-header bg-secondary text-white">{{ __('keywords.sidebar.reports') }}</div>
                <div class="card-body">
                    <h5 class="card-title">{{ __('keywords.reports.userreports') }}</h5>
                    <a href="{{ route('admin.reports.dayreport') }}" class="btn btn-primary">
                        {{ __('keywords.reports.dayreport') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
