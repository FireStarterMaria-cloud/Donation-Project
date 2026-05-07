<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PaymentDetailController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', [CampaignController::class, 'home'])->name('home');

// Static Pages
Route::view('/about',        'about')->name('about');
Route::view('/service',      'service')->name('service');
Route::view('/contact',      'contact')->name('contact');
Route::view('/events',       'events')->name('events');
Route::view('/features',     'features')->name('features');
Route::view('/team',         'team')->name('team');
Route::view('/testimonials', 'testimonials')->name('testimonials');

// Public Campaigns List
Route::get('/campaigns', [CampaignController::class, 'index'])->name('campaigns.index');

// Public Donation Form
Route::get('/donation',  [DonationController::class, 'publicForm'])->name('donation');
Route::post('/donation', [DonationController::class, 'publicStore'])->name('donation.store');

// Public Subscription Form
Route::get('/subscribe',  [SubscriptionController::class, 'create'])->name('subscriptions.create');
Route::post('/subscribe', [SubscriptionController::class, 'store'])->name('subscriptions.store');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profile (Breeze)
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Campaigns CRUD
    Route::get('/campaigns/create',       [CampaignController::class, 'create'])->name('campaigns.create');
    Route::post('/campaigns',             [CampaignController::class, 'store'])->name('campaigns.store');
    Route::get('/campaigns/{id}/edit',    [CampaignController::class, 'edit'])->name('campaigns.edit');
    Route::put('/campaigns/{id}',         [CampaignController::class, 'update'])->name('campaigns.update');
    Route::delete('/campaigns/{id}',      [CampaignController::class, 'destroy'])->name('campaigns.destroy');
    Route::get('/campaigns/{id}',         [CampaignController::class, 'show'])->name('campaigns.show');

    // Categories CRUD
    Route::get('/categories',             [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create',      [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories',            [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{id}',        [CategoryController::class, 'show'])->name('categories.show');
    Route::get('/categories/{id}/edit',   [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{id}',        [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{id}',     [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Donations CRUD (Admin)
    Route::get('/donations',              [DonationController::class, 'index'])->name('donations.index');
    Route::get('/donations/{id}',         [DonationController::class, 'show'])->name('donations.show');
    Route::delete('/donations/{id}',      [DonationController::class, 'destroy'])->name('donations.destroy');

    // Organizations CRUD
    Route::get('/organizations',          [OrganizationController::class, 'index'])->name('organizations.index');
    Route::get('/organizations/create',   [OrganizationController::class, 'create'])->name('organizations.create');
    Route::post('/organizations',         [OrganizationController::class, 'store'])->name('organizations.store');
    Route::get('/organizations/{id}/edit',[OrganizationController::class, 'edit'])->name('organizations.edit');
    Route::put('/organizations/{id}',     [OrganizationController::class, 'update'])->name('organizations.update');
    Route::delete('/organizations/{id}',  [OrganizationController::class, 'destroy'])->name('organizations.destroy');
    Route::get('/organizations/{id}',     [OrganizationController::class, 'show'])->name('organizations.show');

    // Subscriptions (Admin)
    Route::get('/subscriptions',          [SubscriptionController::class, 'index'])->name('subscriptions.index');
    Route::delete('/subscriptions/{id}',  [SubscriptionController::class, 'destroy'])->name('subscriptions.destroy');

    // Users (Admin)
    Route::get('/users',                  [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{id}',             [UserController::class, 'show'])->name('users.show');

    // Payment Details (Admin)
    Route::get('/payment-details',        [PaymentDetailController::class, 'index'])->name('payment-details.index');

});

require __DIR__.'/auth.php';