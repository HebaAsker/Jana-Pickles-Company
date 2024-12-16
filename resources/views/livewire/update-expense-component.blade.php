<div class="col-12">
    <h2>{{ __('keywords.expense.update') }}</h2>
    <div class="card shadow">
        <div class="card-body">
            <form action="{{ secure_url(route('admin.expenses.update', ['expense' => $expense])) }}" method="post"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group mb-4">
                            <label>{{ __('keywords.category.name') }}</label>
                            <select name="category_id" id="Category" class="form-control"
                                wire:model.live='selectedCategory'>

                                @foreach ($expense_categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ $category->id == $expense->category->id ? 'selected' : '' }}>
                                        {{ e($category->name) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group mb-4">
                            <label>{{ __('keywords.expense.price') }}</label>
                            <input placeholder="{{ __('keywords.expense.price') }}" name="price" type="number"
                            min="0" class="form-control" value="{{ $expense->price }}">
                            @error('price')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group mb-4">
                            <label>{{ __('keywords.expense.note') }}</label>
                            <input placeholder="{{ __('keywords.expense.note') }}" name="note" type="text"
                                min="0" class="form-control" value="{{ $expense->note }}">
                            @error('note')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-12">
                        <button type="submit" class="btn mb-2 btn-primary">{{ __('keywords.update') }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
