<?php

use Illuminate\Support\Facades\Route;

Route::post('/school/create', [\App\Http\Controllers\Api\SchoolController::class, 'store']);
Route::post('/school/session/activate', [\App\Http\Controllers\Api\SchoolController::class, 'activateSession']);


Route::get('/student/invoice/details', [\App\Http\Controllers\Api\StudentController::class, 'getInvoiceDetails']);
Route::get('/download-pdf/{invoiceStudent}', [\App\Http\Controllers\Api\StudentController::class, 'downloadStudentInvoicePdf'])->name('api.invoices.student.download.pdf');

// Smile payment result callback route
Route::post('/payments/smile/result', [\App\Http\Controllers\PaymentController::class, 'handleSmileResult'])->name('payments.smile.result');

Route::post('/webhooks/school-sync/create', [\App\Http\Controllers\Api\SchoolSyncWebhookController::class, 'create']);
Route::post('/webhooks/school-sync/update', [\App\Http\Controllers\Api\SchoolSyncWebhookController::class, 'update']);
Route::post('/webhooks/school-sync/delete', [\App\Http\Controllers\Api\SchoolSyncWebhookController::class, 'delete']);
