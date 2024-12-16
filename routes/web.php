<?php

use Livewire\Livewire;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Http\Controllers\{AbsenceController, BackupController, CategoryController, ClientController, ClinicInformationController, EmployeeController, ExpenseCategoriesController, ExpenseController, FinancialController, InvoiceController, PaymentController, ProductCategoryController, ProductController,SalaryController, ReportController, VacationController};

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

// Start admin routes
Route::name('admin.')
    ->prefix(LaravelLocalization::setLocale() . '/')
    ->middleware(['localeSessionRedirect', 'localizationRedirect', 'localeViewPath'])
    ->group(function () {
        Route::middleware(['role:admin'])->group(function () {
            Route::get('/', fn() => view('admin.index'))->name('index');

            // Resource Routes
            Route::resources([
                'client' => ClientController::class,
                'category' => CategoryController::class,
                'payment' => PaymentController::class,
                'expense_categories' => ExpenseCategoriesController::class,
                'expenses' => ExpenseController::class,
                'categories' => ProductCategoryController::class,
                'products' => ProductController::class,
                'employees' => EmployeeController::class,
                'salaries' => SalaryController::class,
                'absences' => AbsenceController::class,
                'vacations' => VacationController::class,
            ]);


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
            //Sessions
            Route::get('/session/create/{client}', [ClientController::class, 'create_session'])->name('session.create');
            Route::get('/client/{client}/edit/session/{client_profile}', [ClientController::class, 'edit_profile'])->name('session.edit');
            Route::post('/session/store/{client}', [ClientController::class, 'store_session'])->name('session.store');
            Route::put('/client/{client}/edit/session/{client_profile}', [ClientController::class, 'update_profile'])->name('session.update');
            Route::delete('sessions/{session}', [SessionController::class, 'destroy_session'])->name('session.destroy');

            // Livewire Update Route
            Livewire::setUpdateRoute(function ($handle) {
                return Route::post('/livewire/update', $handle);
            });
        });

        require __DIR__ . '/auth.php';
    });


    Route::group(['middleware' => ['role:admin|cashier']], function () {
        // Invoice Routes
        Route::get('sell-product', [InvoiceController::class, 'sellpage'])->name('admin.sell-invoice');
        Route::get('/sell-invoices', [InvoiceController::class, 'showSellInvoices'])->name('admin.invoices.sell.index');
        Route::get('/sell-invoices/{id}', [InvoiceController::class, 'showSellInvoiceProducts'])->name('admin.invoices.sell.show');
    });


// End admin routes
