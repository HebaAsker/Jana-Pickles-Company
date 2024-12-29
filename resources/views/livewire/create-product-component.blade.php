<div>
    <!-- Button trigger modal -->
    <button type="button" class="btn btn-primary mb-3" data-toggle="modal" data-target="#addquantitymodal">
        {{"اضافة منتج جديد" }}
    </button>
    <h2>اضافة كمية للمنتج</h2>
    <!-- Form to Add a New Product -->
    <form wire:submit.prevent="addQuantity">

        <!-- Category Field -->
        <div class="form-group mb-4">
            <label>{{ __('keywords.product.category') }}</label>
            <select wire:model.live="addCategory" class="form-control" required>
                <option value="0">{{ __('keywords.product.select_category') }}</option>
                @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            @error('addcategory')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="form-group mb-4">
            <label>سعة المنتج</label>
            <select wire:model.live="addSubcategory" class="form-control" required>
                <option value="0">اختر السعة</option>
                @foreach ($subcategories as $subcategory)
                <option value="{{ $subcategory->id }}">{{ $subcategory->capacity }}</option>
                @endforeach
            </select>
            @error('addsubcategory')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Product Name Field -->
        <div class="form-group mb-4">
            <label>{{ __('keywords.product.name') }}</label>
            <select wire:model="addProduct" class="form-control" required>
                <option value="">{{ __('keywords.product.select_product') }}</option>
                @foreach ($products as $product)
                <option value="{{ $product->id }}" wire:key="product-{{ $product->id }}">{{ $product->name }}</option>
                @endforeach
            </select>
            @error('add_product')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Quantity Field -->
        <div class="form-group mb-4">
            <label>{{ __('keywords.product.quantity') }}</label>
            <input type="number" wire:model.live="add_quantity" class="form-control" required>
            @error('add_quantity')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary">{{ __('keywords.product.add_quantity') }}</button>
    </form>

    <!-- Modal to Add Quantity to Existing Product -->
    <div class="modal fade" wire:ignore.self id="addquantitymodal" tabindex="-1" role="dialog"
        aria-labelledby="addQuantityModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addQuantityModalLabel">{{"اضافة منتج جديد" }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Category Field -->
                    <div class="form-group mb-4">
                        <label>{{ __('keywords.product.category') }}</label>
                        <select wire:model.live="category" class="form-control" required>
                            <option value="">{{ __('keywords.product.select_category') }}</option>
                            @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group mb-4">
                        <label>سعة الفئة</label>
                        <select wire:model.live="subcategory" class="form-control" required>
                            <option value="">اختر السعة</option>
                            @foreach ($subcategories as $subcategory)
                            <option value="{{ $subcategory->id }}">{{ $subcategory->capacity }}</option>
                            @endforeach
                        </select>
                        @error('category')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Product Name Field -->
                    <div class="form-group mb-4">
                        <label>{{ __('keywords.product.name') }}</label>
                        <input type="text" wire:model="name" class="form-control" required>
                        @error('name')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Quantity Field -->
                    <div class="form-group mb-4">
                        <label>{{ __('keywords.product.quantity')  }}</label>
                        <input type="number" wire:model="quantity" class="form-control" required>
                        @error('quantity')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button wire:click="save" class="btn btn-primary">{{ __('keywords.save') }}</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">الغاء</button>
                </div>
            </div>
        </div>
    </div>
</div>
