@extends('admin.master')

@section('title', __('keywords.employee.add_new_employee'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">

            <div class="col-12">
                <h2>{{ __('keywords.employee.add_new_employee') }}</h2>
                <div class="card shadow">
                    <div class="card-body">
                        <form action="{{ secure_url(route('admin.employees.store')) }}" method="post"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <!-- حقل الاسم -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label>{{ __('keywords.employee.name') }}</label>
                                        <input placeholder="{{ __('keywords.employee.name') }}" name="name"
                                            type="text" class="form-control">
                                        @error('name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label>{{ __('keywords.employee.address') }}</label>
                                        <input placeholder="{{ __('keywords.employee.address') }}" name="address"
                                            type="text" class="form-control">
                                        @error('address')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label>{{ __('keywords.employee.phone') }}</label>
                                        <input placeholder="{{ __('keywords.employee.phone') }}" name="phone"
                                            type="text" class="form-control">
                                        @error('phone')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <!-- حقل الراتب -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label>{{ __('keywords.employee.salary') }}</label>
                                        <input type="number" name="salary" required min="0"
                                            placeholder="{{ __('keywords.employee.salary') }}" class="form-control">
                                        @error('salary')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                            </div> <!-- /.row -->

                            <!-- زر الحفظ -->
                            <div class="col-md-12 text-center mt-4">
                                <button type="submit" class="btn btn-primary px-5">{{ __('keywords.save') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
