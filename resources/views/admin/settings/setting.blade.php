@extends('admin.master')

@section('title', __('keywords.services.update'))

@section('content')
    <div class="container mt-4">
        <h2>{{ __('keywords.settings') }}</h2>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.clinic.settings.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">{{ __('keywords.name') }}</label>
                <input type="text" name="name" id="name" class="form-control"
                    value="{{ old('name', $clinicInformation->name ?? '') }}" required>
            </div>

            <div class="form-group">
                <label for="address">{{ __('keywords.address') }}</label>
                <input type="text" name="address" id="address" class="form-control"
                    value="{{ old('address', $clinicInformation->address ?? '') }}" required>
            </div>

            <div class="form-group">
                <label for="phone_number">{{ __('keywords.phone_number') }}</label>
                <input type="text" name="phone_number" id="phone_number" class="form-control"
                    value="{{ old('phone_number', $clinicInformation->phone_number ?? '') }}" required>
            </div>

            <div class="form-group">
                <label for="starting_balance">{{ __('keywords.starting_balance') }}</label>
                <input type="number" name="starting_balance" id="starting_balance" class="form-control"
                    value="{{ old('starting_balance', $clinicInformation->starting_balance ?? '') }}" required>
            </div>

            <button type="submit" class="btn btn-primary">{{ __('keywords.save') }}</button>
        </form>
    </div>
@endsection
