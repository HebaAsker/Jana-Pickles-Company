<div class="col-12">
    <h2>{{ __('keywords.payment.update') }}</h2>
    <div class="card shadow">
        <div class="card-body">
            <form action="{{ secure_url(route('admin.payment.update', ['payment' => $payment])) }}" method="post"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group mb-4">
                            <label>{{ __('keywords.payment.category_name') }}</label>
                            <select name="client_id" id="Client" class="form-control" wire:model.live='selectedClient'>
                                @foreach ($clients as $client)
                                    <option value="{{ $client->id }}"
                                        {{ $client->id == $payment->client->id ? 'selected' : '' }}>
                                        {{ $client->name }}</option>
                                @endforeach
                            </select>
                            @error('category')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group mb-4">
                            <label>{{ __('keywords.payment.category_name') }}</label>
                            <select name="category_id" id="Category" class="form-control" wire:model.live='selectedCategory'>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ $category->id == $payment->Category->id ? 'selected' : '' }}>
                                        {{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group mb-4">
                            <label>{{ __('keywords.payment.service_name') }}</label>
                            <select name="service_id" id="Category" class="form-control" wire:model.live='selectedService'>
                                @foreach ($services as $service)
                                    <option value="{{ $service->id }}"
                                        {{ $service->id == $payment->service->id ? 'selected' : '' }}>
                                        {{ $service->name }}</option>
                                @endforeach
                            </select>
                            @error('category')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group mb-4">
                            <label>{{ __('keywords.payment.price') }}</label>
                            <input wire:model.live='price' placeholder="{{ __('keywords.payment.price') }}" name="price" type="number"
                                min="0" class="form-control">
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-12">
                        <button type="sumbit" class="btn mb-2 btn-primary">{{ __('keywords.update') }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
