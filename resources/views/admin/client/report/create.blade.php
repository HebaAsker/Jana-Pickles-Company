@extends('admin.master')

@section('title', __('keywords.client.create_report') )

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2>{{ __('keywords.client.create_report_for') }} {{ $client->name }}</h2>

                <div class="card shadow">
                    <div class="card-body">
                        <form action="{{ route('admin.reports.store', $client->id) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="report">{{ __('keywords.client.report') }}</label>
                                <textarea id="report" name="report" class="form-control" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">{{ __('keywords.save') }}</button>
                            <a href="{{ route('admin.client.show', $client->id) }}" class="btn btn-secondary">{{ __('keywords.back') }}</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
