@extends('admin.master')

@section('title', __('keywords.expenses_category.add_new_expense_category'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">

            <div class="col-12">
                <h2>{{ __('keywords.expenses_category.add_new_expense_category') }}</h2>
                <div class="card shadow">
                    <div class="card-body">
                        <form action="{{ secure_url(route('admin.expense_categories.store')) }}" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mb-4">
                                        <label>{{ __('keywords.expenses_category.name') }}</label>
                                        <input placeholder="{{ __('keywords.expenses_category.name') }}" name="name"
                                            type="text" class="form-control" required>
                                        @error('name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <button type="submit" class="btn mb-2 btn-primary">{{ __('keywords.save') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
