@extends('admin.master')

@section('title', __('keywords.product.add_new_product'))

@section('content')
    @livewireStyles()
    @livewire('create-product-component')
    @livewireScripts()
@endsection
