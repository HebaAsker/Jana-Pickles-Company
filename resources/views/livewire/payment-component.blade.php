<div class="row">
    {{-- Client Select --}}
    <div class="col-md-6">
        <div class="form-group mb-4">
            <label>{{ __('keywords.payment.client_name') }}</label>
            <select name="client_id" class="form-control select2">
                @foreach ($clients as $client)
                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                @endforeach
            </select>
            @error('client_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>

    {{-- Category Select --}}
    <div class="col-md-6">
        <div class="form-group mb-4">
            <label>{{ __('keywords.payment.category_name') }}</label>
            <select name="category_id" wire:model.live="selectedCategory" class="form-control">
                <option value="">{{ __('keywords.subcategory.select_category') }}</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>

    {{-- Service Select --}}
    <div class="col-md-6">
        <div class="form-group mb-4">
            <label>{{ __('keywords.payment.service_name') }}</label>
            <select name="service_id" wire:model.live = "selectedService" class="form-control">
                <option value="">{{ __('keywords.expense.service_name') }}</option>
                @if ($services)
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}">{{ $service->name }}</option>
                    @endforeach
                @else
                    <option value="">...</option>
                @endif
            </select>
            @error('service_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>

    {{-- Price Input --}}
    <div class="col-md-6">
        <div class="form-group mb-4">
            <label>{{ __('keywords.payment.price') }}</label>
            <input type="number" name="price" required class="form-control" wire:model.live="price">
            @error('price')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>

    {{-- Submit Button --}}
    <div class="col-md-12">
        <button type="submit" class="btn mb-2 btn-primary">{{ __('keywords.save') }}</button>
    </div>
</div>
