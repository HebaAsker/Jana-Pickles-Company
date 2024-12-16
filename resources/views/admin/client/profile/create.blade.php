@extends('admin.master')

@section('title', __('keywords.client.create_profile'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2>{{ __('keywords.client.create_profile_for') }} {{ $client->name }}</h2>

                <div class="card shadow">
                    <div class="card-body">
                        <form action="{{ route('admin.profile.store', $client->id) }}" method="POST">
                            @csrf
                            <div class="form-row mb-4">
                                <label for="profile_type">
                                    اختار نوع الملف الخاص بالمريض
                                </label>
                                <select class="form-control" name="profile_type" id="profile_type">
                                    <option value="pt" {{ old('profile_type') == 'pt' ? 'selected' : '' }}>{{ __('keywords.pt') }}</option>
                                    <option value="diet" {{ old('profile_type') == 'diet' ? 'selected' : '' }}>{{ __('keywords.diet') }}</option>
                                </select>
                            </div>
                            <div id="dynamic-form">
                                @if(old('fields'))
                                    @foreach(old('fields') as $index => $field)
                                        <div class="form-row align-items-center mt-2">
                                            <div class="col-md-5">
                                                <input type="text" name="fields[{{ $index }}][label]" class="form-control" 
                                                       value="{{ $field['label'] }}" placeholder="{{ __('keywords.client.field_label') }}" required>
                                            </div>
                                            <div class="col-md-5">
                                                <input type="text" name="fields[{{ $index }}][value]" class="form-control" 
                                                       value="{{ $field['value'] }}" placeholder="{{ __('keywords.client.field_value') }}" required>
                                            </div>
                                            <div class="col-md-2">
                                                <button type="button" class="btn btn-danger remove-field">{{ __('keywords.remove') }}</button>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="form-row align-items-center">
                                        <div class="col-md-5">
                                            <input type="text" name="fields[0][label]" class="form-control"
                                                   placeholder="{{ __('keywords.client.field_label') }}" required>
                                        </div>
                                        <div class="col-md-5">
                                            <input type="text" name="fields[0][value]" class="form-control"
                                                   placeholder="{{ __('keywords.client.field_value') }}" required>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="button" class="btn btn-danger remove-field">{{ __('keywords.remove') }}</button>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <button type="button" id="add-field" class="btn btn-success my-3">{{ __('keywords.add_field') }}</button>
                            <button type="submit" class="btn btn-primary">{{ __('keywords.save') }}</button>
                            <a href="{{ route('admin.client.show', $client->id) }}" class="btn btn-secondary">{{ __('keywords.back') }}</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let fieldIndex = {{ old('fields') ? count(old('fields')) : 1 }};

        document.getElementById('add-field').addEventListener('click', function() {
            let dynamicForm = document.getElementById('dynamic-form');
            let newField = document.createElement('div');
            newField.classList.add('form-row', 'align-items-center', 'mt-2');
            newField.innerHTML = `
                <div class="col-md-5">
                    <input type="text" name="fields[${fieldIndex}][label]" class="form-control" placeholder="{{ __('keywords.client.field_label') }}" required>
                </div>
                <div class="col-md-5">
                    <input type="text" name="fields[${fieldIndex}][value]" class="form-control" placeholder="{{ __('keywords.client.field_value') }}" required>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger remove-field">{{ __('keywords.remove') }}</button>
                </div>
            `;
            dynamicForm.appendChild(newField);

            newField.querySelector('.remove-field').addEventListener('click', function() {
                dynamicForm.removeChild(newField);
            });

            fieldIndex++;
        });
    </script>
@endsection
