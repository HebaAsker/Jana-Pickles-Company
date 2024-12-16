@extends('admin.master')

@section('title', __('keywords.payment.show_payment'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">

            <div class="col-12">
                <h2>{{ __('keywords.category.category_details') }}</h2>
                <div class="card shadow">
                    <div class="card-body">
                        <div class="mb-4">
                            <strong>{{ __('keywords.payment.client_name') }} :</strong>
                            <span>{{ $payment->client->name }}</span>
                        </div>
                        <div class="mb-4">
                            <strong>{{ __('keywords.payment.category_name') }} :</strong>
                            <span>{{ $payment->category->name }}</span>
                        </div>
                        <div class="mb-4">
                            <strong>{{ __('keywords.payment.service_name') }} :</strong>
                            <span>{{ $payment->service->name }}</span>
                        </div>
                        <div class="mb-4">
                            <strong>{{ __('keywords.payment.date') }} :</strong>
                            <span>{{ $payment->created_at }}</span>
                        </div>
                        <div class="mb-4">
                            <strong>{{ __('keywords.payment.date') }} :</strong>
                            <span>{{ $payment->updated_at }}</span>
                        </div>
                        <div class="mb-4">
                            <strong>{{ __('keywords.payment.price') }} :</strong>
                            <span>{{ $payment->price }}</span>
                        </div>
                        <a href="{{ secure_url(route('admin.payment.index')) }}" class="btn btn-secondary">Back to
                            {{ __('keywords.payment.name') . ' Table' }}</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
