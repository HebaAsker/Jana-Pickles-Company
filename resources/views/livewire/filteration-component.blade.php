<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12">
            <form class="mb-3" id="filter-form">
                <div class="input-group">
                    <select wire:model.live='month' name="month" class="form-control" id="month-filter">
                        <option value="">اختر الشهر</option>
                        @foreach ($arabic_months as $m => $month_name)
                        <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                            {{ $month_name }}
                        </option>
                        @endforeach
                    </select>

                    <select wire:model.live='year' name="year" class="form-control" id="year-filter">
                        <option value="">اختر السنة</option>
                        @for ($y = now()->year; $y >= now()->subYears(5)->year; $y--)
                        <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                        @endfor
                    </select>
                </div>
            </form>


            <div class="card shadow mb-4">
                <div class="card-body">
                    <h5 class="card-title">{{ __('keywords.expense.index') }}</h5>
                    <table class="table table-hover" id="expensesTable">
                        <thead>
                            <tr>
                                <th class="text-center text-dark" width="5%">ID</th>
                                <th class="text-center text-dark">{{ __('keywords.expense.category') }}</th>
                                <th class="text-center text-dark">{{ __('keywords.expense.price') }}</th>
                                <th class="text-center text-dark">{{ __('keywords.expense.bills_date') }}</th>
                                <th class="text-center text-dark">{{ __('keywords.expense.note') }}</th>
                                <th class="text-center text-dark" width="15%">{{ __('keywords.expense.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody id="expenses-tbody">
                            @if ($data != null)
                            @foreach ($data as $expense)
                            <tr>
                                <td class="text-center">{{ $expense->id }}</td>
                                <td class="text-center">{{ $expense->category->name }}</td>
                                <td class="text-center">{{ number_format($expense->price, 2) }}</td>
                                <td class="text-center">{{ $expense->created_at->format('Y-m-d') }}</td>
                                <td class="text-center">{{ $expense->note }}</td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center">
                                        <a href="{{ secure_url(route('admin.expenses.edit', ['expense' => $expense])) }}" class="btn btn-success mr-2">
                                            <i class="fe fe-edit-2"></i>
                                        </a>
                                        <form class="d-inline" action="{{ secure_url(route('admin.expenses.destroy', ['expense' => $expense])) }}" method="post">
                                            @csrf
                                            @method('delete')
                                            <button class="btn btn-danger" type="button" onclick="if(confirm('Are you sure you want to delete this expense?')) { this.closest('form').submit(); }">
                                                <i class="fe fe-trash"></i>
                                            </button>
                                        </form>
                                        <a href="{{ secure_url(route('admin.expenses.show', ['expense' => $expense])) }}" class="btn btn-primary ml-2">
                                            <i class="fe fe-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                            @else
                            <tr>
                                <td class="text-center alert alert-danger" colspan="6">
                                    {{ __('keywords.expense.no_expenses_found') }}
                                </td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                    <h5> {{ __('keywords.expense.all_expenses_price')." : " .$total_prices . " " .__('keywords.currency') }}</h5>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        @if ($data !=null)
                            <div>
                                {{ $data->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
