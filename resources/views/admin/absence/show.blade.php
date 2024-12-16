@extends('admin.master')

@section('title', __('keywords.absence.show_absence'))

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12">
            <h2>{{ __('keywords.absence.absence_details') }}</h2>
            <div class="card shadow">
                <div class="card-body">
                    <div class="mb-4">
                        <strong>{{ __('keywords.absence.employee') }}:</strong>
                        <span>{{ $employee->name }}</span>
                    </div>
                    <div class="mb-4">
                        <strong>{{ __('keywords.absence.total_absence_days_this_month') }}:</strong>
                        <span>{{ $month_absences->count() }}</span>
                    </div>
                    <h4>{{ __('keywords.absence.absence_dates_this_month') }}</h4>
                    @if($month_absences->isEmpty())
                        <p>{{ __('keywords.absence.no_absences') }}</p>
                    @else
                        <div class="d-flex flex-wrap">
                            @foreach ($month_absences as $absence)
                                <span class="badge badge-primary m-1" style="font-size: 16px;">{{ $absence->created_at->format('Y-m-d') }}</span>
                            @endforeach
                        </div>
                    @endif

                    <div class="mb-4 mt-4">
                        <strong>{{ __('keywords.absence.total_absence_days_this_year') }}:</strong>
                        <span>{{ $year_absences->count() }}</span>
                    </div>
                    <h4>{{ __('keywords.absence.absence_dates_this_year') }}</h4>
                    @if($year_absences->isEmpty())
                        <p>{{ __('keywords.absence.no_absences') }}</p>
                    @else
                        <div class="d-flex flex-wrap">
                            @foreach ($year_absences as $absence)
                                <span class="badge badge-secondary m-1" style="font-size: 16px;">{{ $absence->created_at->format('Y-m-d') }}</span>
                            @endforeach
                        </div>
                    @endif
                    <a href="{{ secure_url(route('admin.absences.index')) }}" class="btn btn-secondary mt-4">{{ __('keywords.back_to') }}</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
