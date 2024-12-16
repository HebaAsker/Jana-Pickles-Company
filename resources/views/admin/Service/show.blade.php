@extends('admin.master')

@section('title', __('keywords.category.show_category'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">

            <div class="col-12">
                <h2>{{ __('keywords.category.category_details') }}</h2>
                <div class="card shadow">
                    <div class="card-body">
                        <div class="mb-4">
                            <strong>{{ __('keywords.services.name') }}:</strong>
                            <span>{{ $service->name }}</span>
                        </div>
                        <div class="mb-4">
                            <strong>{{ __('keywords.services.price') }}:</strong>
                            <span>{{ $service->price }}</span>
                        </div>
                        <div class="mb-4">
                            <strong>{{ __('keywords.category.name') }}:</strong>
                            <span>{{ $service->Category->name }}</span>
                        </div>
                        <a href="{{ secure_url(route('admin.category.index')) }}" class="btn btn-secondary">Back to {{ __('keywords.services.index') }}</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
