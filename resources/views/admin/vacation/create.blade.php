@extends('admin.master')

@section('title', __('keywords.vacation.add_new_vacation'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2>{{ __('keywords.vacation.add_new_vacation') }}</h2>
                <div class="card shadow">
                    <div class="card-body">
                        <form action="{{ secure_url(route('admin.vacations.store')) }}" method="post">
                            @csrf
                            <div class="form-group mb-4">
                                <label>{{ __('keywords.vacation.employee') }}</label>
                                <select name="employee_id" class="form-control" required>
                                    <option value="">{{ __('keywords.vacation.select_employee') }}</option>
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                                    @endforeach
                                </select>
                                @error('employee_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <input type="hidden" name="created_at" value="{{ now() }}">
                            <button type="submit" class="btn mb-2 btn-primary">{{ __('keywords.save') }}</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
