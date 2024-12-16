@extends('admin.master')

@section('title', __('keywords.product_category.show_category'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2>{{ __('keywords.product_category.category_details') }}</h2>
                <div class="card shadow">
                    <div class="card-body">
                        <div class="mb-4">
                            <h3>{{ __('keywords.product_category.name') }} : {{ $category->name }}</h3>
                        </div>
                        <a href="{{ secure_url(route('admin.categories.index')) }}" class="btn btn-secondary">
                            {{ __('keywords.Back_to') . ' ' . __('keywords.product_category.index') }}
                        </a>
                    </div>
                    <a href="{{ secure_url(route('admin.categories.index')) }}" class="btn btn-secondary">
                        {{ __('keywords.Back_to') . " " . __('keywords.product_category.index') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
