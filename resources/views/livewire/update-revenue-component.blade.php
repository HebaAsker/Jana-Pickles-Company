<div class="col-12">
    <h2>{{ __('keywords.revenue.update') }}</h2>
    <div class="card shadow">
        <div class="card-body">
            <form action="{{ secure_url(route('admin.revenues.update', ['revenue' => $revenue])) }}" method="post"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group mb-4">
                            <label>{{ __('keywords.category.name') }}</label>
                            <select name="category_id" id="Category" class="form-control"
                                wire:model.live='selectedCategory'>

                                @foreach ($revenue_categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ $category->id == $revenue->category->id ? 'selected' : '' }}>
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
                            <label>{{ __('keywords.revenue.price') }}</label>
                            <input placeholder="{{ __('keywords.revenue.price') }}" name="price" type="number"
                            min="0" class="form-control" value="{{ $revenue->price }}">
                            @error('price')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group mb-4">
                            <label>{{ __('keywords.salary.employee') }}</label>
                            <select name="employee_id" class="form-control" required>
                                <option value="">{{ __('keywords.salary.select_employee') }}</option>
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                                @endforeach
                            </select>
                            @error('employee_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        </div>
                    <div class="col-md-12">
                        <div class="form-group mb-4">
                            <label>{{ __('keywords.revenue.note') }}</label>
                            <input placeholder="{{ __('keywords.revenue.note') }}" name="note" type="text"
                                min="0" class="form-control" value="{{ $revenue->note }}">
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
