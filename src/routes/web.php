<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [ItemController::class, 'index'])->name('items.index');
Route::get('/item/{item_id}', [ItemController::class, 'show'])->whereNumber('item_id')->name('items.show');

Route::middleware('guest')->group(function () {
	Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
	Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

	Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
	Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
	->middleware('auth')
	->name('logout');

Route::middleware('auth')->group(function () {
	Route::get('/email/verify', function () {
		return view('auth.verify-email');
	})->name('verification.notice');

	Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
		$request->fulfill();

		return redirect()->route('profile.edit');
	})->middleware('signed')->name('verification.verify');

	Route::post('/email/verification-notification', function (Request $request) {
		$request->user()->sendEmailVerificationNotification();

		return back()->with('status', 'verification-link-sent');
	})->middleware('throttle:6,1')->name('verification.send');
});

Route::middleware('auth')->group(function () {
	Route::get('/mypage', [ProfileController::class, 'index'])->name('mypage.index');
	Route::get('/mypage/profile', [ProfileController::class, 'edit'])->name('profile.edit');
	Route::put('/mypage/profile', [ProfileController::class, 'update'])->name('profile.update');
	Route::get('/sell', [ItemController::class, 'create'])->name('items.create');
	Route::post('/sell', [ItemController::class, 'store'])->name('items.store');
	Route::post('/item/{item_id}/like', [ItemController::class, 'toggleLike'])->whereNumber('item_id')->name('items.like');
	Route::post('/item/{item_id}/comment', [ItemController::class, 'storeComment'])->whereNumber('item_id')->name('items.comment');
	Route::get('/purchase/{item_id}', [ItemController::class, 'purchase'])->whereNumber('item_id')->name('items.purchase');
	Route::post('/purchase/{item_id}', [ItemController::class, 'storePurchase'])->whereNumber('item_id')->name('items.purchase.store');
	Route::get('/purchase/{item_id}/success', [ItemController::class, 'purchaseSuccess'])->whereNumber('item_id')->name('items.purchase.success');
	Route::get('/purchase/{item_id}/cancel', [ItemController::class, 'purchaseCancel'])->whereNumber('item_id')->name('items.purchase.cancel');
	Route::get('/purchase/address/{item_id}', [ItemController::class, 'editPurchaseAddress'])->whereNumber('item_id')->name('purchase.address.edit');
	Route::put('/purchase/address/{item_id}', [ItemController::class, 'updatePurchaseAddress'])->whereNumber('item_id')->name('purchase.address.update');
});
