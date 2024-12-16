@extends('admin.master')

@section('title', __('keywords.salary.add_new_salary'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">

            <div class="col-12">
                <h2>{{ __('keywords.salary.add_new_salary') }}</h2>
                <br>
                <div class="card shadow">
                    <div class="card-body">
                        <form action="{{ secure_url(route('admin.salaries.store')) }}" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mb-4">
                                        <label>{{ __('keywords.salary.employee') }}</label>
                                        <select name="employee_id" class="form-control" required>
                                            <option value="">{{ __('keywords.salary.select_employee') }}</option>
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
                                    <div class="form-group mb-4">
                                        <label>{{ __('keywords.salary.week') }}</label>
                                        <input dir="rtl" type="date" name="week" required class="form-control" placeholder="{{ __('keywords.salary.week') }}">
                                        @error('week')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div> <!-- /.col -->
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
