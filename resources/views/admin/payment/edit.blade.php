@extends('admin.master')

@section('title', __('keywords.services.update'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">

            @livewire('UpdatePayment-component', ['payment' => $payment])

        </div>
    </div>
@endsection
