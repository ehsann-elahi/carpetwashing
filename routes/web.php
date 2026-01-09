<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\PriceController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\TestimonialController;


Route::get('/clear-cache', function () {
    Artisan::call('optimize:clear');
    return 'DONE'; //Return anything
});
Auth::routes();

Route::get('/', [FrontController::class, 'index'])->name('index');
Route::get('/book-online', [FrontController::class, 'show'])->name('booking');

Route::post('/booking', [FrontController::class, 'booking_store'])->name('booking.store');

Route::post('/contact-us', [FrontController::class, 'contact_store'])->name('contact.store');

Route::post('/newsletter', [FrontController::class, 'news_store'])->name('news');
Route::get('/contact-us', [FrontController::class, 'contact_index'])->name('contact');
Route::get('/pricing', [FrontController::class, 'view_price'])->name('price');

Route::get('/services', [FrontController::class, 'service'])->name('service');
Route::get('/services/{slug}', [FrontController::class, 'servicedetail'])->name('service.detail');

Route::get('/about-us', [FrontController::class, 'showAboutUs'])->name('about');

// Blog list
Route::get('/blog', [FrontController::class, 'viewBlog'])->name('blogList');

// Blog detail
Route::get('/blog-detail/{slug}', [FrontController::class, 'showdetailBlog'])->name('blogDetail');

Route::get('/thank-you', [FrontController::class, 'showthnakYou'])->name('thankYou.show');

Route::get('/blog_details', [FrontController::class, 'blog_details']);
Route::get('/faq', [FrontController::class, 'showFAQs'])->name('faq');
Route::get('/thank-you', [FrontController::class, 'showthnakYou'])->name('thankYou.show');

Route::get('/testimonials', [TestimonialController::class, 'index'])->name('testimonials');
Route::post('/testimonials', [TestimonialController::class, 'store'])->name('testimonials.store');

Route::get('/admin/login', [PageController::class, 'adminlogin'])->name('admin')->middleware('guest:admin');

Route::prefix('admin')->middleware('auth:admin')->group(function () {
    Route::get('/profile', [PageController::class, 'AdminProfile'])->name('profile');
    Route::post('/profile', [PageController::class, 'profilesave'])->name('profile');
    Route::post('/profileupdate', [PageController::class, 'profileupdate'])->name('profileupdate');
    Route::get('/adminchangepassword', [PageController::class, 'adminchangepassword'])->name('adminchangepassword');
    Route::post('/adminupdatepassword', [PageController::class, 'adminupdatepassword'])->name('adminupdatepassword');

    Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');
    Route::resource('prices', PriceController::class);
    Route::get('/BookingList', [PageController::class, 'bookingList'])->name('BookingList.index');
    Route::delete('/Booking/Destroy/{id}', [PageController::class, 'bookingDestroy'])->name('Booking.destroy');
    Route::get('/admin/booking/{id1}/update-status/{id2}', [PageController::class, 'updateStatus'])->name('booking-st');

    Route::get('/promotion', [PromotionController::class, 'index'])->name('promotion.index');
    Route::post('/promotion', [PromotionController::class, 'store'])->name('promotion.store');

    Route::resource('blogs', BlogController::class);
    Route::get('admin/testimonials', [TestimonialController::class, 'adminList'])->name('admin.testimonials');
    Route::get('admin/testimonial/approve/{id}', [TestimonialController::class, 'approve'])->name('testimonial.approve');
    Route::get('admin/testimonial/reject/{id}', [TestimonialController::class, 'reject'])->name('testimonial.reject');
});
