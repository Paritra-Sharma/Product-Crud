<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\mailController;

Route::get('/import', function () {
    return view('import');
});

Route::post('/import', [ImportController::class, 'import'])->name('product.import');


Route::get('/', function () { return view('Sign_up'); });
Route::post('/signup', [AuthController::class, 'store'])->name('Sign_up');
Route::get('/login', function () { return view('login'); });
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/email/verify', function () { return redirect('/product'); })->name('verification.notice');  





Route::middleware(['auth', 'admin'])->group(function () {


Route::get('/addProduct', function () { return view('addProduct'); });
Route::post('/add_item', [ProductController::class, 'store'])->name('addProduct');

Route::get('edit/{id}', [ProductController::class, 'edit'])->name('edit');
Route::put('edit/{id}', [ProductController::class, 'update']); 

Route::delete('/product/photo/{id}', [ProductController::class, 'deletePhoto']);
Route::get('/delete/{id}', [ProductController::class, 'destroy'])->name('delete');
});
Route::middleware('auth')->group(function () {
    
Route::get('/mail',[mailController::class,'index'])->name('mail');
Route::post('/send-email', [MailController::class, 'sendMail'])->name('send.email');

Route::get('/mails.notification', [MailController::class, 'sendMail'])->name('send.email');
Route::get('/mail_history', [mailController::class, 'fetch'])->name('mail_history');


Route::post('/mail', [ProductController::class, 'redirect_mail'])->name('mail');




Route::get('/product', [ProductController::class, 'index']);
Route::get('/pdf_file', [ExportController::class, 'exportPdf'])->name('products.pdf');
Route::get('/export-products', [ExportController::class, 'export'])->name('products.export');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
});