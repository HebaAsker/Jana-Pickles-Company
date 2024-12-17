@extends('admin.master')

@section('title', __('keywords.expense.add_new_expense'))

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        @livewire('expense-component')
    </div>
</div>


@endsection
