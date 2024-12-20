@extends('admin.master')

@section('title', __('keywords.revenue.add_new_revenue'))

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        @livewire('revenue-component')
    </div>
</div>


@endsection
