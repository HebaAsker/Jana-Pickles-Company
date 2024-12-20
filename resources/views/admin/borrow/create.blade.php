@extends('admin.master')

@section('title', __('keywords.borrow.add_new_borrow'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2>{{ __('keywords.borrow.add_new_borrow') }}</h2>
                <div class="card shadow">
                    <div class="card-body">
                        <form action="{{ secure_url(route('admin.borrows.store')) }}" method="post">
                            @csrf
                            <div class="form-group mb-4">
                                <label>{{ __('keywords.borrow.employee') }}</label>
                                <select name="employee_id" class="form-control" required>
                                    <option value="">{{ __('keywords.borrow.select_employee') }}</option>
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                                    @endforeach
                                </select>
                                @error('employee_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="form-group mb-4">
                                <label>{{ __('keywords.salary.amount') }}</label>
                                <input type="number" name="amount" required class="form-control" placeholder="{{ __('keywords.salary.amount') }}">
                                @error('amount')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <button type="submit" class="btn mb-2 btn-primary">{{ __('keywords.save') }}</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
