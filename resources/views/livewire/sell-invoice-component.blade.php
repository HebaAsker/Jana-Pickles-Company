<div>
    <!-- الجزء العلوي: حقول الإدخال -->
    <div class="container">
        <div class="row">
            @if (session('error'))
                @script
                    <script>
                        Swal.fire({
                            icon: 'error',
                            title: {{__('keywords.success') }},
                            text: '{{ session('error') }}',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    </script>
                @endscript
            @endif
            <div class="col-md-2">
                <select class="form-control" wire:model.live="customerName">
                    <option value="">{{__('keywords.select_consumer') }}</option>
                    @foreach ($customerNames as $customerName)
                        <option value="{{ $customerName->id }}">{{ $customerName->name }}</option>
                    @endforeach
                </select>
                @error('customerName')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="col-md-2">
                <select class="form-control" wire:model.live="category">
                    <option value="">{{__('keywords.select_category') }}</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-control" wire:model.live="product">
                    <option value="">{{__('keywords.select_product') }}</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" class="form-control" wire:model="quantity" min="1" placeholder="{{__('keywords.quantity') }}">
                <p>{{__('keywords.available_quantity') }} : {{ $actule_quantity }}</p>
            </div>
            <div class="col-md-2">
                <input type="number" class="form-control" wire:model="price" min="1" placeholder="{{__('keywords.price') }}">
            </div>
        </div>
        <div class="row justify-content-center mt-3">
            <div class="col-md-6">
                <button class="btn btn-primary btn-block" wire:click="addProduct">{{ $button_config }}</button>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <h5>{{__('keywords.added_products') }}:</h5>
        <table class="table table-bordered table-striped table-hoverd">
            <thead class="thead-dark">
                <tr>
                    <th class="text-center" scope="col">{{__('keywords.product_name') }}</th>
                    <th class="text-center" scope="col">{{__('keywords.quantity') }}</th>
                    <th class="text-center" scope="col">{{__('keywords.price') }}</th>
                    <th class="text-center" scope="col">{{__('keywords.total') }}</th>
                    <th class="text-center" scope="col">{{__('keywords.actions') }}</th> <!-- عمود للإجراءات -->
                </tr>
            </thead>
            <tbody>
                @foreach ($addedProducts as $index => $product)
                    <tr>
                        <td class="text-center">{{ $product['name'] }}</td>
                        <td class="text-center">{{ $product['quantity'] }}</td>
                        <td class="text-center">{{ $product['price'] . ' ' . __('keywords.currency') }}</td>
                        <td class="text-center">{{ $product['total'] . ' ' . __('keywords.currency') }}</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-warning"
                                wire:click="editProduct({{ $index }})">{{__('keywords.edit') }}</button>
                            <button class="btn btn-sm btn-danger"
                                wire:click="removeProduct({{ $index }})">{{__('keywords.delete') }}</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <!-- حساب إجمالي الفاتورة -->
        @php
            $totalAmount = 0;
            foreach ($addedProducts as $product) {
                $totalAmount += $product['price'] * $product['quantity']; // حساب السعر الكلي
            }
        @endphp

        <div class="mt-3">
            <strong>{{__('keywords.total_invoice') }}: {{ $totalAmount . ' ' . __('keywords.currency') }} </strong>
        </div>
    </div>

    <!-- الجزء السفلي: زر حفظ الفاتورة -->
    <div class="container mt-4">
        <button class="btn btn-success btn-block" wire:click="saveInvoice">{{__('keywords.save_invoice') }}</button>
    </div>

</div>
@livewireScripts
@script
    <script>
        $wire.on('notify', () => {
            alert(event.detail[0].message);
        });
    </script>
    <script>
        $wire.on('print', () => {
            alert(event.detail[0].message);
        });
    </script>

@endscript
