@extends('admin.master')

@section('title', __('keywords.expenses_category.update'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">

            <div class="col-12">
                <h2>{{ __('keywords.expenses_category.update') }}</h2>
                <div class="card shadow">
                    <div class="card-body">
                        <form action="{{ secure_url(route('admin.expense_categories.update', ['expense_category' => $expense_category->id])) }}" method="post">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mb-4">
                                        <label>{{ __('keywords.expenses_category.name') }}</label>
                                        <input placeholder="{{ __('keywords.expenses_category.name') }}" name="name"
                                            type="text" class="form-control" value="{{ $expense_category->name }}" required>
                                        @error('name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <button type="submit" class="btn mb-2 btn-primary">{{ __('keywords.update') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
