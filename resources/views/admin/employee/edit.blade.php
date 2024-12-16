@extends('admin.master')

@section('title', __('keywords.employee.update'))

@section('content')
    <div class="container-fluid">
        <h2>{{ __('keywords.employee.update') }}</h2>
        <div class="row justify-content-center">

            <div class="col-12">
                <div class="card shadow">
                    <div class="card-body">
                        <form action="{{ secure_url(route('admin.employees.update', ["employee" => $employee])) }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mb-4">
                                        <label>{{ __('keywords.employee.name') }}</label>
                                        <input placeholder="{{ __('keywords.employee.name') }}" name="name" type="text" class="form-control" value="{{ $employee->name }}">
                                        @error('name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group mb-4">
                                        <label>{{ __('keywords.employee.phone') }}</label>
                                        <input type="text" name="phone" required placeholder="{{ __('keywords.employee.phone') }}" class="form-control" value="{{ $employee->phone }}">
                                        @error('phone')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group mb-4">
                                        <label>{{ __('keywords.employee.address') }}</label>
                                        <input type="text" name="address" required placeholder="{{ __('keywords.employee.address') }}" class="form-control" value="{{ $employee->address }}">
                                        @error('address')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group mb-4">
                                        <label>{{ __('keywords.employee.salary') }}</label>
                                        <input type="number" name="salary" required placeholder="{{ __('keywords.employee.salary') }}" class="form-control" value="{{ $employee->salary }}">
                                        @error('salary')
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
