@extends('admin.master')

@section('title', __('keywords.expense.show_expense'))

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12">
            <h2>{{ __('keywords.expense.expense_details') }}</h2>
            <div class="card shadow">
                <div class="card-body">
                    <div class="mb-4">
                        <h3>{{ __('keywords.expense.category') }} : {{ ($expense->category->name) }}</h3>
                    </div>
                    <div class="mb-4">
                        <h3>{{ __('keywords.expense.price') }} : {{ ($expense->price) }}</h3>
                    </div>
                    <div class="mb-4">
                        <h3>{{ __('keywords.expense.note') }} : {{ ($expense->note) }}</h3>
                    </div>
                    <a href="{{ secure_url(route('admin.expenses.index')) }}" class="btn btn-secondary">
                         {{__('keywords.back_to' )." ". __('keywords.expense.index') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
