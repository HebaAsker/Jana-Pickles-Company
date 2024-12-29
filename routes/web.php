<?php

use Livewire\Livewire;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Http\Controllers\{AbsenceController, BackupController, BorrowController, CategoryController, ClientController, ClinicInformationController, EmployeeController, ExpenseCategoriesController, ExpenseController, FinancialController, InvoiceController, PaymentController, ProductCategoryController, ProductController, ProductSubCategoryController, SalaryController, ReportController, VacationController,RevenueController};

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::post('/backup', [BackupController::class, 'createBackup'])->name('backup.create');
Route::get('/print_invoice/{id}',[InvoiceController::class,'print_invoice'])->name('invoice.print');
// Start admin routes
Route::name('admin.')
->prefix(LaravelLocalization::setLocale() . '/')
->middleware(['localeSessionRedirect', 'localizationRedirect', 'localeViewPath'])
->group(function () {
            Route::middleware('auth:web')->group(function(){
                Route::middleware('role:admin')->group(function(){
                    Route::get('/', fn() => view('admin.index'))->name('index');
                    // Resource Routes
                    Route::resources([
                        'client' => ClientController::class,
                        'category' => CategoryController::class,
                        'payment' => PaymentController::class,
                        'expense_categories' => ExpenseCategoriesController::class,
                        'expenses' => ExpenseController::class,
                        'revenues' => RevenueController::class,
                        'categories' => ProductCategoryController::class,
                        'subcategories' => ProductSubCategoryController::class,
                        'products' => ProductController::class,
                        'employees' => EmployeeController::class,
                        'salaries' => SalaryController::class,
                        'absences' => AbsenceController::class,
                        'vacations' => VacationController::class,
                        'borrows' => BorrowController::class,
                    ]);
                    Route::get('borrow/return_borrow',[BorrowController::class,'return_borrow_show'])->name('return_show');
                    Route::post('borrow/return_borrow_forEMP',[BorrowController::class,'return_borrow'])->name('return_store');

                    Route::get('payment/{payment_id}', [PaymentController::class, 'print'])->name('payment.print');

                    Route::get('admin/employees/search', [EmployeeController::class, 'search'])->name('employees.search');
                    Route::get('admin/salaries/search', [SalaryController::class, 'search'])->name('salaries.search');
                    Route::get('admin/absences/search', [AbsenceController::class, 'search'])->name('absences.search');

                    // Reports and Settings Routes
                    Route::get('reports/DayReport', [FinancialController::class, 'index'])->name('reports.dayreport');
                    Route::get('/settings', [ClinicInformationController::class, 'showSettingsForm'])->name('clinic.settings');
                    Route::post('/settings', [ClinicInformationController::class, 'storeSettings'])->name('clinic.settings.store');

                    // Report Routes
                    Route::get('/reports/create/{client}', [ReportController::class, 'create'])->name('reports.create');
                    Route::post('/reports/store/{client}', [ReportController::class, 'store'])->name('reports.store');
                    Route::get('/reports/edit/{report}', [ReportController::class, 'edit'])->name('reports.edit');
                    Route::put('/reports/update/{report}', [ReportController::class, 'update'])->name('reports.update');
                    //Profile Routes
                    Route::get('/profile/create/{client}', [ClientController::class, 'create_profile'])->name('profile.create');
                    Route::get('/client/{client}/edit/profile/{client_profile}', [ClientController::class, 'edit_profile'])->name('profile.edit');
                    Route::post('/profile/store/{client}', [ClientController::class, 'store_profile'])->name('profile.store');
                    Route::put('/client/{client}/edit/profile/{client_profile}', [ClientController::class, 'update_profile'])->name('profile.update');

                });
                Route::get('sell-product', [InvoiceController::class, 'sellpage'])->name('sell-invoice');
                Route::get('/sell-invoices', [InvoiceController::class, 'showSellInvoices'])->name('invoices.sell.index');
                Route::get('/sell-invoices/{id}', [InvoiceController::class, 'showSellInvoiceProducts'])->name('invoices.sell.show');
                            // Livewire Update Route
            Livewire::setUpdateRoute(function ($handle) {
                return Route::post('/livewire/update', $handle);
            });
            });

            require __DIR__ . '/auth.php';


        });


// End admin routes
