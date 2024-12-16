@extends('admin.master')

@section('title', __('keywords.vacation.edit'))

@section('content')
    <div class="container-fluid">
        <h2>{{ __('keywords.vacation.edit') }}</h2>
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-body">
                        <form action="{{ secure_url(route('admin.vacations.update', ['vacation' => $vacation])) }}" method="post">
                            @csrf
                            @method('PUT')
                            <div class="form-group mb-4">
                                <label>{{ __('keywords.vacation.employee') }}</label>
                                <select name="employee_id" class="form-control" required>
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}" {{ $employee->id == $vacation->employee_id ? 'selected' : '' }}>
                                            {{ $employee->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('employee_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <button type="submit" class="btn mb-2 btn-primary">{{ __('keywords.update') }}</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
