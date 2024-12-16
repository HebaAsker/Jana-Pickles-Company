@extends('admin.master')

@section('title', __('keywords.expense_services.add_new_service'))

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        @livewire('expense-component')
    </div>
</div>


@endsection
