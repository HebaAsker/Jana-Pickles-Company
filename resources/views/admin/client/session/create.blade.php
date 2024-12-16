@extends('admin.master')

@section('title', __('keywords.client.create_session'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2>{{ __('keywords.client.create_session_for') }} {{ $client->name }}</h2>
                <div class="card shadow">
                    <div class="card-body">
                        <form action="{{ route('admin.session.store', $client) }}" method="POST">
                            @csrf
                            <!-- Doctor Selection -->
                            <div class="form-row align-items-center mt-2">
                                <div class="col-md-12">
                                    <label for="doctor_id">{{ __('keywords.client.select_doctor') }}</label>
                                    <select name="doctor_id" id="doctor_id" class="form-control" required>
                                        <option value="">{{ __('keywords.client.select_doctor') }}</option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}"
                                                @if (Auth::user()->id == $user->id) selected @endif>
                                                {{ $user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Session Name Field -->
                            <div class="form-row align-items-center mt-2">
                                <div class="col-md-12">
                                    <label for="session_name">{{ __('keywords.client.session_name') }}</label>
                                    <input type="text" id="session_name" name="session_name" class="form-control"
                                        placeholder="{{ __('keywords.client.session_name') }}" required>
                                </div>
                            </div>

                            <!-- Notes Field -->
                            <div class="form-row align-items-center mt-2">
                                <div class="col-md-12">
                                    <label for="notes">{{ __('keywords.client.session_notes') }}</label>
                                    <input type="text" id="notes" name="notes" class="form-control"
                                        placeholder="{{ __('keywords.client.session_notes') }}" required>
                                </div>
                            </div>

                            <!-- Session Date Field -->
                            <div class="form-row align-items-center mt-2">
                                <div class="col-md-12">
                                    <label for="session_date">{{ __('keywords.client.session_date') }}</label>
                                    <input type="date" id="session_date" name="session_date" class="form-control"
                                        required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary mt-3">{{ __('keywords.save') }}</button>
                            <a href="{{ route('admin.client.show', $client->id) }}"
                                class="btn btn-secondary mt-3">{{ __('keywords.back') }}</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
