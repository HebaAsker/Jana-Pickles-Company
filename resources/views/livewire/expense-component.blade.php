        <div class="col-12">
            <h2>{{ __('keywords.expense.add_new_expense') }}</h2>
            <div class="card shadow">
                <div class="card-body">
                    <form action="{{ secure_url(route('admin.expenses.store')) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group mb-4">
                                    <label>{{ __('keywords.expenses_category.name') }}</label>
                                    <select name="category_id" wire:model.live="selectedCategory" class="form-control" required>
                                        <option value="">{{ __('keywords.expense.select_category') }}</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ e($category->name) }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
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
                                <div class="form-group mb-4" id="price-field">
                                    <label>{{ __('keywords.expense.price') }}</label>
                                    <input placeholder="{{ __('keywords.expense.price') }}" name="price" type="number" step="0.01" class="form-control" id="priceInput" required>
                                    @error('price')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group mb-4" id="note-field">
                                    <label>{{ __('keywords.expense.note') }}</label>
                                    <input placeholder="{{ __('keywords.expense.note') }}" name="note" type="text" step="0.01" class="form-control" id="noteInput">
                                    @error('note')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-12">
                                <button type="submit" class="btn mb-2 btn-primary">{{ __('keywords.save') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
