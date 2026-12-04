<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TeamController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::post('/forgot-password/request-otp', [ForgotPasswordController::class, 'requestOtp']);
Route::post('/forgot-password/verify-otp', [ForgotPasswordController::class, 'verifyOtp']);
Route::post('/forgot-password/reset', [ForgotPasswordController::class, 'resetPassword']);

Route::post('/contact', [ContactController::class, 'send']);

Route::get('/featured-services', [ServiceController::class, 'getFeaturedServices']); 
Route::get('/featured-gallery', [GalleryController::class, 'getFeaturedGallery']); 
Route::get('/featured-teams', [TeamController::class, 'getFeaturedTeam']); 
Route::get('/featured-products', [ProductController::class, 'getFeaturedProducts']); 


Route::get('/services', [ServiceController::class, 'index']);
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);
Route::get('/product-categories', [ProductController::class, 'productCategory']);
Route::get('/list-services', [ServiceController::class, 'getAllServices']);
Route::get('/services/{id}', [ServiceController::class, 'show']);
Route::get('/gallery-images', [GalleryController::class, 'index']);  
Route::get('/team-members', [TeamController::class, 'index']);  
Route::get('/team/{id}', [TeamController::class, 'show']);
Route::post('/register', [AuthController::class, 'register']);

Route::post('/login', [AuthController::class, 'login']);




Route::middleware('auth:sanctum')->group(function () {
    Route::post('customer/logout', [AuthController::class, 'logout']);
    Route::get('/invoices', [InvoiceController::class, 'index']);
    Route::post('/store-appointment', [AppointmentController::class, 'store']);
    Route::get('/appointments', [AppointmentController::class, 'index']);
    Route::post('/cart', [CartController::class, 'store']);
    Route::get('/cart', [CartController::class, 'getCart']);
    Route::get('/cart-count', [CartController::class, 'cartItemCount']);
    Route::put('/cart/{item}', [CartController::class, 'updateItemQuantity']);
    Route::get('/cart/{cart_id}', [CartController::class, 'show']);
    Route::post('/store/orders', [OrderController::class, 'store']);
    // Remove item from cart
    Route::delete('/cart/{item}', [CartController::class, 'removeItem']);     
    Route::get('/cart/remove-promo/{id}', [CartController::class, 'removePromoCode']);  
    Route::get('/user/notifications', [NotificationController::class, 'getAllNotifications']); 
    Route::post('/create-razorpay-order', [PaymentController::class, 'createRazorpayOrder']);
    Route::get('/orders', [OrderController::class, 'index']);   
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    // Apply promo code
    Route::post('/cart/apply-promo', [CartController::class, 'applyPromoCode']);
    Route::post('/appointments/{appointment_id}/cancel', [AppointmentController::class, 'cancel']);
    Route::post('/appointments/{appointment}/reschedule', [AppointmentController::class, 'reschedule']);
    Route::post('/user/notifications/{id}/read', [NotificationController::class, 'markAsRead']);

});
