@extends('admin.master')

@section('title', __('keywords.absence.add_new_absence'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2>{{ __('keywords.absence.add_new_absence') }}</h2>
                <div class="card shadow">
                    <div class="card-body">
                        <form action="{{ secure_url(route('admin.absences.store')) }}" method="post">
                            @csrf
                            <div class="form-group mb-4">
                                <label>{{ __('keywords.absence.employee') }}</label>
                                <select name="employee_id" class="form-control" required>
                                    <option value="">{{ __('keywords.absence.select_employee') }}</option>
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
