@extends('admin.master')

@section('title', __('keywords.salary.show_salary'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2>{{ __('keywords.salary.salary_details') }}</h2>
                <br>
                <div class="card shadow">
                    <div class="card-body">
                        <div class="mb-4">
                            <strong>{{ __('keywords.salary.employee') }}:</strong>
                            <span>{{ $salary->employee->name }}</span>
                        </div>
                        <div class="mb-4">
                            <strong>{{ __('keywords.salary.amount') }}:</strong>
                            <span>{{ $salary->amount }}</span>
                        </div>
                        <div class="mb-4">
                            <strong>{{ __('keywords.salary.week') }}:</strong>
                            <span>{{ $salary->week->locale('ar')->translatedFormat('j F Y') }} - {{ $salary->week->addWeek()->locale('ar')->translatedFormat('j F Y') }}</span>
                        </div>
                        <a href="{{ secure_url(route('admin.salaries.index')) }}" class="btn btn-secondary">Back to Salaries</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
