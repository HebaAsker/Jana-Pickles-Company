@extends('admin.master')

@section('title', __('keywords.salary.edit_salary'))

@section('content')
    <div class="container-fluid">
        <h2>{{ __('keywords.salary.edit_salary') }}</h2>
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-body">
                        <form action="{{ secure_url(route('admin.salaries.update', ["salary" => $salary])) }}" method="post">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mb-4">
                                        <label>{{ __('keywords.salary.employee') }}</label>
                                        <select name="employee_id" class="form-control" required>
                                            <option value="">{{ __('keywords.select_employee') }}</option>
                                            @foreach ($employees as $employee)
                                                <option value="{{ $employee->id }}" {{ $employee->id == $salary->employee_id ? 'selected' : '' }}>
                                                    {{ $employee->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('employee_id')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group mb-4">
                                        <label>{{ __('keywords.salary.amount') }}</label>
                                        <input type="number" name="amount" required class="form-control" value="{{ $salary->amount }}">
                                        @error('amount')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group mb-4">
                                        <label>{{ __('keywords.salary.week') }}</label>
                                        <input type="text" name="week" required class="form-control" value="{{ $salary->week }}">
                                        @error('week')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div> <!-- /.col -->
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
