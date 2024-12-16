@extends('admin.master')

@section('title', __('keywords.expense.update'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            @livewire('update-expense-component', ['expense' => $expense,])

        </div>
    </div>
@endsection
