<?php

use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SettingController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\V1\ChartOfAccountsController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\InvoiceController;
// use App\Http\Controllers\V1\InvoiceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\TransactionController;


require __DIR__ . '/auth.php';


Route::middleware(['auth', 'active', 'verified'])->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    Route::middleware('role:' . User::ROLE_ADMIN)->group(function () {
        Route::prefix('transactions')->name('transactions.')->group(function () {
            Route::get('/', [TransactionController::class, 'index'])->name('index');
            Route::post('/', [TransactionController::class, 'store'])->name('store');
        });

        Route::prefix('schools')->name('schools.')->group(function () {
            Route::get('/', [SchoolController::class, 'index'])->name('index');
        });

        //Staff Members Routes Only Added By Admin inside Schools
        Route::prefix('staff')->name('staff.')->group(function () {
            Route::get('/{school}', [StaffController::class, 'index'])->name('members');
            Route::get('/add/{school}', [StaffController::class, 'add'])->name('add');
            Route::post('/store', [StaffController::class, 'store'])->name('store');
            Route::get('/toggle-status/{user}', [StaffController::class, 'toggleStatus'])->name('toggle.status');
            Route::get('/edit/{school}/{staffId}', [StaffController::class, 'edit'])->name('edit');
            Route::post('/update', [StaffController::class, 'update'])->name('update');
        });
        Route::prefix('roles')->name('roles.')->group(function () {
            Route::get('/', [RoleController::class, 'index'])->name('index');
            Route::post('/', [RoleController::class, 'store'])->name('store');
            Route::get('/add', [RoleController::class, 'add'])->name('add');
            Route::get('/edit/{role}', [RoleController::class, 'edit'])->name('edit');
            Route::post('/update/{role}', [RoleController::class, 'update'])->name('update');
            Route::delete('/delete', [RoleController::class, 'delete'])->name('delete');
            Route::post('/get/other/', [RoleController::class, 'getOtherRoles'])->name('other');
            Route::post('/get-role-permissions', [RoleController::class, 'getRolePermissions'])->name('get.role.permissions');
        });
    });


    Route::prefix('schools')->name('schools.')->group(function () {
        Route::get('/details/{id}', [SchoolController::class, 'details'])->name('details');
        Route::get('/get/{school}/{type}', [SchoolController::class, 'getData'])->name('get.data');
        Route::post('/accounts', [SchoolController::class, 'storeNewAccount'])->name('accounts.store');
        Route::post('/{school}/accounts/sync-bank-api', [SchoolController::class, 'syncBankApi'])->name('accounts.sync-bank-api');
        Route::post('/{school}/undepositedfunds/preview', [SchoolController::class, 'previewUndepositedDeposit'])->name('undeposited.preview');
        Route::post('/{school}/undepositedfunds/deposit', [SchoolController::class, 'createUndepositedDeposit'])->name('undeposited.deposit');

        Route::get('{school}/undepositedfunds/manage-generated-codes', [SchoolController::class, 'manageGeneratedCodes'])->name('undeposited.manage.generated.codes');
        Route::get('{school}/undepositedfunds/codes/{deposit}/items', [SchoolController::class, 'undepositedCodeItems'])->name('undeposited.codes.items');
        Route::delete('{school}/undepositedfunds/codes/{deposit}', [SchoolController::class, 'deleteUndepositedCode'])->name('undeposited.codes.delete');
        Route::get('{school}/undepositedfunds/{fund}/details', [SchoolController::class, 'undepositedFundDetails'])->name('undeposited.details');
        Route::get('{school}/undepositedfunds/{fund}/receipt', [SchoolController::class, 'downloadUndepositedFundReceipt'])->name('undeposited.receipt');

        Route::post('get/account/details', [SchoolController::class, 'accountDetails'])->name('account.details');
        Route::post('accounts/update', [SchoolController::class, 'updateAccount'])->name('account.update');
        Route::post('accounts/password/update', [SchoolController::class, 'updateAccountPassword'])->name('account.password.update');
        Route::post('accounts/state/toggle', [SchoolController::class, 'toggleAccountState'])->name('account.state.toggle');
    });

    Route::prefix('invoices')->name('invoices.')->group(function () {
        Route::get('/', [InvoiceController::class, 'index'])->name('index');
        Route::get('/', [InvoiceController::class, 'index'])->name('index');
        Route::post('/', [InvoiceController::class, 'store'])->name('store');
        Route::get('/details/{invoice}', [InvoiceController::class, 'details'])->name('details');
        Route::put('/{invoice}', [InvoiceController::class, 'update'])->name('update');
        Route::delete('/{invoice}', [InvoiceController::class, 'destroy'])->name('destroy');
        Route::get('/student-details/{invoiceStudent}', [InvoiceController::class, 'getStudentDetails'])->name('student.details');
        Route::get('/payment-info/{invoiceStudent}', [InvoiceController::class, 'paymentInfo'])->name('student.payment.info');
        Route::post('/pay-by-balance/{invoiceStudent}', [InvoiceController::class, 'payByBalance'])->name('student.pay.by.balance');
        Route::get('/download-pdf/{invoiceStudent}', [InvoiceController::class, 'downloadStudentInvoicePdf'])->name('student.download.pdf');
        Route::post('/bulk-print/{invoice}', [InvoiceController::class, 'bulkPrintStudentInvoicesPdf'])->name('bulk.print');
        Route::get('/bulk-exports', [InvoiceController::class, 'bulkExportsIndex'])->name('bulk.exports');
        Route::get('/bulk-exports/{export}/status', [InvoiceController::class, 'bulkExportStatus'])->name('bulk.exports.status');
        Route::get('/bulk-exports/{export}/download', [InvoiceController::class, 'bulkExportDownload'])->name('bulk.exports.download');
        Route::post('/assign-students/{invoice}', [InvoiceController::class, 'assignStudents'])->name('assign.students');
        Route::get('/available-students-dt/{invoice}', [InvoiceController::class, 'availableStudentsDataTable'])->name('available.students.dt');
    });

    Route::prefix('students')->name('students.')->group(function () {
        Route::get('/', [StudentController::class, 'index'])->name('index');
        Route::get('/details/{id}', [StudentController::class, 'details'])->name('details');
        Route::get('/get/payment-history/{id}', [StudentController::class, 'getPaymentHistory'])->name('payment.history');
        Route::get('/receipt/{id}', [StudentController::class, 'downloadPaymentReceipt'])->name('payment.receipt');
        Route::get('/get/{student}/{type}', [StudentController::class, 'getData'])->name('get.data');
        Route::get('/invoice-student/{invoiceStudent}', [StudentController::class, 'invoiceStudentDetails'])->name('invoice.student.details');
    });

    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [CategoriesController::class, 'index'])->name('index');
        Route::post('/', [CategoriesController::class, 'store'])->name('store');
        Route::put('/{category}', [CategoriesController::class, 'update'])->name('update');
        Route::delete('/{category}', [CategoriesController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('income')->name('income.')->group(function () {
        Route::get('/', [IncomeController::class, 'index'])->name('index');
        Route::post('/', [IncomeController::class, 'store'])->name('store');
        Route::post('/assign/category', [IncomeController::class, 'assignCategory'])->name('assign.category');
        Route::get('/details/{income}', [IncomeController::class, 'details'])->name('details');
        Route::get('/receipt/{income}', [IncomeController::class, 'downloadReceipt'])->name('receipt');
        Route::get('/search-students', [IncomeController::class, 'searchStudents'])->name('search.students');
        Route::get('/student/{student}/invoices', [IncomeController::class, 'studentInvoices'])->name('student.invoices');
        Route::post('/allocate/student', [IncomeController::class, 'allocateStudent'])->name('allocate.student');
    });

    Route::prefix('expense')->name('expense.')->group(function () {
        Route::get('/', [ExpenseController::class, 'index'])->name('index');
        Route::post('/store', [ExpenseController::class, 'store'])->name('store');
        Route::get('/details/{expense}', [ExpenseController::class, 'details'])->name('details');
        Route::post('/allocate', [ExpenseController::class, 'allocate'])->name('allocate');
        Route::post('/assign/category', [ExpenseController::class, 'assignCategory'])->name('assign.category');

    });

    Route::prefix('vendors')->name('vendors.')->group(function () {
        Route::get('/', [VendorController::class, 'index'])->name('index');
        Route::post('/', [VendorController::class, 'store'])->name('store');
        Route::put('/{vendor}', [VendorController::class, 'update'])->name('update');
        Route::delete('/{vendor}', [VendorController::class, 'destroy'])->name('destroy');
    });

    Route::post('/change-session', [DashboardController::class, 'change'])->name('change-session');
    Route::get('/get-sections/{schoolClass}', [\App\Http\Controllers\CommonController::class, 'getSectionsByClass'])->name('get.sections.by.class');


    //Settings route
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [SettingController::class, 'index'])->name('general');
        Route::get('/currencies', [SettingController::class, 'currencies'])->name('currencies');
        Route::post('/currencies', [SettingController::class, 'storeCurrency'])->name('currencies.store');
        Route::post('/currencies/set-default', [SettingController::class, 'setSchoolDefaultCurrency'])->name('currencies.set-default');
        Route::post('/currencies/set-admin-default', [SettingController::class, 'setAdminDefaultCurrency'])->name('currencies.set-admin-default');
        Route::post('/currencies/rates', [SettingController::class, 'storeExchangeRates'])->name('currencies.rates.store');
        Route::get('/currencies/rates', [SettingController::class, 'fetchExchangeRates'])->name('currencies.rates.fetch');
        Route::put('/currencies/{currency}', [SettingController::class, 'updateCurrency'])->name('currencies.update');
        Route::delete('/currencies/{currency}', [SettingController::class, 'destroyCurrency'])->name('currencies.destroy');
    });

    Route::prefix('chartofaccounts')->name('chartofaccounts.')->group(function () {
        Route::get('/', [ChartOfAccountsController::class, 'index'])->name('index');
        Route::post('/', [ChartOfAccountsController::class, 'store'])->name('store');
        Route::put('/{chartofaccount}', [ChartOfAccountsController::class, 'update'])->name('update');
        Route::delete('/{chartofaccount}', [ChartOfAccountsController::class, 'destroy'])->name('destroy');
    });


    Route::get('phpinfo', function () {
        echo phpinfo();
    });
});

Route::get('invoice/payment/online/{id}', [PaymentController::class, 'invoiceOnlinePayment'])->name('invoice.payment.online');
Route::post('invoice/payment/online', [PaymentController::class, 'initiateInvoiceOnlinePayment'])->name('invoice.payment.online.initiate');
Route::get('payments/smile/return/{orderReference}', [PaymentController::class, 'handleSmileReturn'])->name('payments.smile.return');
Route::get('payments/smile/cancel/{orderReference}', [PaymentController::class, 'handleSmileCancel'])->name('payments.smile.cancel');
Route::get('payments/smile/failed/{orderReference}', [PaymentController::class, 'handleSmileFailed'])->name('payments.smile.failed');
Route::get('payments/smile/response/{orderReference}/{status}', [PaymentController::class, 'showSmileResponse'])->name('payments.smile.response');
