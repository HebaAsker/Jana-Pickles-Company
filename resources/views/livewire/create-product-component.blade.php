<div>
    <form wire:submit.prevent="save">
        @csrf

        <!-- Category Field -->
        <div class="form-group mb-4">
            <label>{{ __('keywords.product.category') }}</label>
            <select wire:model="category" class="form-control" required>
                <option value="">{{ __('keywords.product.select_category') }}</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Product Name Field -->
        <div class="form-group mb-4">
            <label>{{ __('keywords.product.name') }}</label>
            <div>
                <select wire:model="name" class="form-control" @if($addNewProduct) disabled @endif>
                    <option value="">{{ __('keywords.product.select_product') }}</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->name }}">{{ $product->name }}</option>
                    @endforeach
                </select>
                @if (!$addNewProduct)
                    <button type="button" wire:click="$set('addNewProduct', true)" class="btn btn-link mt-2">
                        {{ __('keywords.product.add_new') }}
                    </button>
                @endif
            </div>

            @if ($addNewProduct)
                <input type="text" placeholder="{{ __('keywords.product.name') }}" class="form-control mt-2" wire:model="newProductName">
            @endif

            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            @error('newProductName')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Quantity Field -->
        <div class="form-group mb-4">
            <label>{{ __('keywords.product.quantity') }}</label>
            <input type="number" wire:model="quantity" class="form-control" required>
            @error('quantity')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary">{{ __('keywords.product.add_product') }}</button>
    </form>
</div>
