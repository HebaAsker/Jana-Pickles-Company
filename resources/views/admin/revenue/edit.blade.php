@extends('admin.master')

@section('title', __('keywords.revenue.update'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            @livewire('update-revenue-component', ['revenue' => $revenue,])

        </div>
    </div>
@endsection
