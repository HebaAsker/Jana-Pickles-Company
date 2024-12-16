@extends('admin.master')

@section('title', __('keywords.vacation.show_vacation'))

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12">
            <h2>{{ __('keywords.vacation.vacation_details') }}</h2>
            <div class="card shadow">
                <div class="card-body">
                    <div class="mb-4">
                        <strong>{{ __('keywords.vacation.employee') }}:</strong>
                        <span>{{ $employee->name }}</span>
                    </div>
                    <div class="mb-4">
                        <strong>{{ __('keywords.vacation.total_vacation_days_this_month') }}:</strong>
                        <span>{{ $month_vacations->count() }}</span>
                    </div>
                    <h4>{{ __('keywords.vacation.vacation_dates_this_month') }}</h4>
                    @if($month_vacations->isEmpty())
                        <p>{{ __('keywords.vacation.no_vacations') }}</p>
                    @else
                        <div class="d-flex flex-wrap">
                            @foreach ($month_vacations as $vacation)
                                <span class="badge badge-primary m-1" style="font-size: 16px;">{{ $vacation->created_at->format('Y-m-d') }}</span>
                            @endforeach
                        </div>
                    @endif

                    <div class="mb-4 mt-4">
                        <strong>{{ __('keywords.vacation.total_vacation_days_this_year') }}:</strong>
                        <span>{{ $year_vacations->count() }}</span>
                    </div>
                    <h4>{{ __('keywords.vacation.vacation_dates_this_year') }}</h4>
                    @if($year_vacations->isEmpty())
                        <p>{{ __('keywords.vacation.no_vacations') }}</p>
                    @else
                        <div class="d-flex flex-wrap">
                            @foreach ($year_vacations as $vacation)
                                <span class="badge badge-secondary m-1" style="font-size: 16px;">{{ $vacation->created_at->format('Y-m-d') }}</span>
                            @endforeach
                        </div>
                    @endif
                    <a href="{{ secure_url(route('admin.vacations.index')) }}" class="btn btn-secondary mt-4">{{ __('keywords.back_to') }}</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
