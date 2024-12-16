@extends('admin.master')

@section('title', __('keywords.employee.show_employee'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">

            <div class="col-12">
                <h2>{{ __('keywords.employee.employee_details') }}</h2>
                <div class="card shadow">
                    <div class="card-body">
                        <div class="mb-4">
                            <strong>{{ __('keywords.employee.name') }}:</strong>
                            <span>{{ $employee->name }}</span>
                        </div>
                        <div class="mb-4">
                            <strong>{{ __('keywords.employee.address') }}:</strong>
                            <span>{{ $employee->address }}</span>
                        </div>
                        <div class="mb-4">
                            <strong>{{ __('keywords.employee.phone') }}:</strong>
                            <span>{{ $employee->phone }}</span>
                        </div>
                        <div class="mb-4">
                            <strong>{{ __('keywords.employee.salary') }}:</strong>
                            <span>{{ $employee->salary }}</span>
                        </div>

                        <h3>{{ __('keywords.absence.absence_dates_this_month') }}</h3>
                        @if($absences->isEmpty())
                            <p>{{ __('keywords.employee.no_absence_records') }}</p>
                        @else
                            <ul>
                                @foreach($absences as $absence)
                                    <li>{{ $absence->created_at->format('Y-m-d') }}</li>
                                @endforeach
                            </ul>
                        @endif

                        <a href="{{ secure_url(route('admin.employees.index')) }}" class="btn btn-secondary">Back to Employees</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
