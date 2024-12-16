@extends('admin.master')

@section('title', __('keywords.client.edit_report') )

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2>{{ __('keywords.client.edit_report') }}</h2>
                <form action="{{ route('admin.reports.update', $report->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="report" class="form-label">{{ __('keywords.client.report') }}</label>
                        <textarea id="report" name="report" class="form-control" required>{{ old('report', $report->report) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">{{ __('keywords.client.update_report') }}</button>
                    <a href="{{ route('admin.client.show', $report->client->id) }}" class="btn btn-secondary">{{ __('keywords.back') }}</a>
                </form>
            </div>
        </div>
    </div>
@endsection
