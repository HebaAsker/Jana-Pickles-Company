@extends('admin.master')

@section('title', __('keywords.expenses_category.show_category'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">

            <div class="col-12">
                <h2>{{ __('keywords.expenses_category.category_details') }}</h2>
                <div class="card shadow">
                    <div class="card-body">
                        <div class="mb-4">
                            <h2 style="display: inline">{{ __('keywords.expenses_category.name') }} : {{ $expense_category->name }} </h2>
                        </div>
                        <a href="{{ secure_url(route('admin.expense_categories.index')) }}" class="btn btn-secondary">
                            {{ __('keywords.Back_to') }} {{ __('keywords.expenses_category.index') }}
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
