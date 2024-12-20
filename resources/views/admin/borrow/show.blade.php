@extends('admin.master')

@section('title', __('keywords.borrow.show_borrow'))

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12">
            <h2>{{ __('keywords.borrow.borrow_details') }}</h2>
            <div class="card shadow">
                <div class="card-body">
                    <div class="mb-4">
                        <strong>{{ __('keywords.borrow.employee') }}:</strong>
                        <span>{{ $employee->name }}</span>
                    </div>
                    <div class="mb-4">
                        <strong>{{ __('keywords.borrow.total_borrow_days_this_month') }}:</strong>
                        <span>{{ $month_borrows->count() }}</span>
                    </div>
                    <h4>{{ __('keywords.borrow.borrow_dates_this_month') }}</h4>
                    @if($month_borrows->isEmpty())
                        <p>{{ __('keywords.borrow.no_borrows') }}</p>
                    @else
                        <div class="d-flex flex-wrap">
                            @foreach ($month_borrows as $borrow)
                                <span class="badge badge-primary m-1" style="font-size: 16px;">{{ $borrow->created_at->format('Y-m-d') }}</span>
                            @endforeach
                        </div>
                    @endif

                    <div class="mb-4 mt-4">
                        <strong>{{ __('keywords.borrow.total_borrow_days_this_year') }}:</strong>
                        <span>{{ $year_borrows->count() }}</span>
                    </div>
                    <h4>{{ __('keywords.borrow.borrow_dates_this_year') }}</h4>
                    @if($year_borrows->isEmpty())
                        <p>{{ __('keywords.borrow.no_borrows') }}</p>
                    @else
                        <div class="d-flex flex-wrap">
                            @foreach ($year_borrows as $borrow)
                                <span class="badge badge-secondary m-1" style="font-size: 16px;">{{ $borrow->created_at->format('Y-m-d') }}</span>
                            @endforeach
                        </div>
                    @endif
                    <a href="{{ secure_url(route('admin.borrows.index')) }}" class="btn btn-secondary mt-4">{{ __('keywords.back_to') }}</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
