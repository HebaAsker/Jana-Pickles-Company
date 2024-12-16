@extends('admin.master')

@section('title', __('keywords.reports.dayreport'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-body">
                        <h5 class="card-title">
                            {{ __('keywords.reports.dayreport') }}</h5>
                        @livewire('financial-overview')
                    </div>
                </div>
            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div>
@endsection
