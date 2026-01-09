<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\Backend;
use App\Http\Controllers\PostController;
use App\Http\Controllers\homeController;
use App\Http\Controllers\empController;
use App\Http\Controllers\AddtocardController;
use App\Http\Controllers\AllBooksController;
use App\Http\Controllers\StripePaymentController;
use App\Http\Controllers\addbookController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});









//authentication
Route::get('backend.index',[ homeController::class,'indexfunction' ])->middleware('auth','admin');
Route::get('index',[ empController::class,'empfunction' ])->middleware('auth','user');
// Route::post('/add-to-cart/{id}', [addbookController::class, 'addToCart'])->name('cart.add');


Route::get('/about', function () {
    return view('about');
});

Route::get('/shop', function () {
    return view('shop');
});
Route::get('/shop',[BookController::class,'userindex']);

Route::get('/blog', function () {
    return view('blog');
});

 Route::get('/contact', function () {
     return view('contact');
 });

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('contacts',ContactController::class);
Route::get('backend' ,[Backend::class,'backend']);

require __DIR__.'/auth.php';
Route::get('addproduct', [AddtocardController::class, 'index']);
// Route::post('/cart/add', [AddtocardController::class, 'addToCart'])->name('cart.add');

Route::resource('post',PostController::class);
Route::resource('book',BookController::class);
Route::resource('feedback',FeedbackController::class);

Route::get('admin/dashboard',[homeController::class,'indexfunction'])->middleware('auth','admin');
Route::get('employee/dashboard',[empController::class,'indexfunction2'])->middleware('auth','employee');


Route::get('/bookViews',[AllBooksController::class,'index']);


// Route::middleware(['auth'])->group(function () {
//     Route::post('/add-to-cart/{id}', [addbookController::class, 'addToCart'])->name('cart.add');
//     Route::get('/cart', [addbookController::class, 'viewCart'])->name('cart.view');
// });

Route::get('/shop', [BookController::class, 'userindex'])->name('shop'); // Shop page
Route::post('/add-to-cart/{id}', [addbookController::class, 'addToCart'])->name('cart.add'); // Add to cart
Route::get('/cart', [addbookController::class, 'viewCart'])->name('cart.view'); // View cart


Route::post('/cart/update/{id}', [addbookController::class, 'updateCart'])->name('cart.update');
Route::post('/cart/delete/{id}', [addbookController::class, 'deleteFromCart'])->name('cart.delete');


Route::controller(StripePaymentController::class)->group(function(){
    Route::get('stripe', 'stripe');
    Route::post('stripe', 'stripePost')->name('stripe.post');
});


