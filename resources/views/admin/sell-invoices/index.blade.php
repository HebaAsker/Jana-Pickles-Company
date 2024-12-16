@extends('admin.master')

@section('title', __('keywords.invoice.sell'))
@section('content')
    @livewire('all-sales-invoices-component')
@endsection
