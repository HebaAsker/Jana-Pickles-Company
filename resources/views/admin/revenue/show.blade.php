@extends('admin.master')

@section('title', __('keywords.revenue.show_revenue'))

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12">
            <h2>{{ __('keywords.revenue.revenue_details') }}</h2>
            <div class="card shadow">
                <div class="card-body">
                    <div class="mb-4">
                        <h3>{{ __('keywords.revenue.category') }} : {{ ($revenue->category->name) }}</h3>
                    </div>
                    <div class="mb-4">
                        <h3>{{ __('keywords.revenue.price') }} : {{ ($revenue->price) }}</h3>
                    </div>
                    <div class="mb-4">
                        <h3>{{ __('keywords.revenue.note') }} : {{ ($revenue->note) }}</h3>
                    </div>
                    <a href="{{ secure_url(route('admin.revenues.index')) }}" class="btn btn-secondary">
                         {{__('keywords.back_to' )." ". __('keywords.revenue.index') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
