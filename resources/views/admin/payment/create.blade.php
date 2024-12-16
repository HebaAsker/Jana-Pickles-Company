@extends('admin.master')

@section('title', __('keywords.payment.add'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">

            <div class="col-12">
                <h2>{{ __('keywords.payment.add') }}</h2>
                <div class="card shadow">
                    <div class="card-body">
                        <form action="{{ secure_url(route('admin.payment.store')) }}" method="post"
                            enctype="multipart/form-data">
                            @csrf
                            <livewire:payment-component/>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
