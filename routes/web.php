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
| Public Routes (Anyone can access — no login needed)
|--------------------------------------------------------------------------
*/

Route::get('/',              [CampaignController::class, 'home'])->name('home');
Route::view('/about',        'about')->name('about');
Route::view('/service',      'service')->name('service');
Route::view('/contact',      'contact')->name('contact');
Route::view('/events',       'events')->name('events');
Route::view('/features',     'features')->name('features');
Route::view('/team',         'team')->name('team');
Route::view('/testimonials', 'testimonials')->name('testimonials');

// Public Campaigns (everyone can view)
Route::get('/campaigns', [CampaignController::class, 'publicCampaigns'])->name('campaigns.public');

// Public Donation Form (guest can donate)
Route::get('/donation',  [DonationController::class, 'publicForm'])->name('donation');
Route::post('/donation', [DonationController::class, 'publicStore'])->name('donation.store');

// Public Subscription
Route::get('/subscribe',  [SubscriptionController::class, 'create'])->name('subscriptions.create');
Route::post('/subscribe', [SubscriptionController::class, 'store'])->name('subscriptions.store');

/*
|--------------------------------------------------------------------------
| Authenticated Routes (Must be logged in)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    
  //admin dashboard
  Route::get('/dashboard', function () {
    if (auth()->user()->hasRole('admin')) {
        return view('admin.dashboard');
    }
    return view('donor.dashboard');
})->name('dashboard');

    // Profile — all logged in users
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |----------------------------------------------------------------------
    | Admin Only Routes
    |----------------------------------------------------------------------
    */
    Route::middleware(['role:admin'])->group(function () {

        // Users
        Route::get('/users',      [UserController::class, 'index'])->name('users.index');
        Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');

        // Organizations
        Route::get('/organizations',           [OrganizationController::class, 'index'])->name('organizations.index');
        Route::get('/organizations/create',    [OrganizationController::class, 'create'])->name('organizations.create');
        Route::post('/organizations',          [OrganizationController::class, 'store'])->name('organizations.store');
        Route::get('/organizations/{id}/edit', [OrganizationController::class, 'edit'])->name('organizations.edit');
        Route::put('/organizations/{id}',      [OrganizationController::class, 'update'])->name('organizations.update');
        Route::delete('/organizations/{id}',   [OrganizationController::class, 'destroy'])->name('organizations.destroy');
        Route::get('/organizations/{id}',      [OrganizationController::class, 'show'])->name('organizations.show');

        // Categories
        Route::get('/categories',           [CategoryController::class, 'index'])->name('categories.index');
        Route::get('/categories/create',    [CategoryController::class, 'create'])->name('categories.create');
        Route::post('/categories',          [CategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{id}',      [CategoryController::class, 'show'])->name('categories.show');
        Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{id}',      [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{id}',   [CategoryController::class, 'destroy'])->name('categories.destroy');

        // Payment Details
        Route::get('/payment-details', [PaymentDetailController::class, 'index'])->name('payment-details.index');

        // Subscriptions management
        Route::get('/subscriptions',         [SubscriptionController::class, 'index'])->name('subscriptions.index');
        Route::get('/subscriptions/{id}',    [SubscriptionController::class, 'show'])->name('subscriptions.show');
        Route::delete('/subscriptions/{id}', [SubscriptionController::class, 'destroy'])->name('subscriptions.destroy');

        // Donations management
        Route::get('/donations',       [DonationController::class, 'index'])->name('donations.index');
        Route::get('/donations/{id}',  [DonationController::class, 'show'])->name('donations.show');
        Route::delete('/donations/{id}', [DonationController::class, 'destroy'])->name('donations.destroy');
    });

    /*
    |----------------------------------------------------------------------
    | Admin OR Org-Manager Routes
    |----------------------------------------------------------------------
    */
    Route::middleware(['role:admin|org-manager'])->group(function () {

        // Campaigns CRUD
        Route::get('/campaigns/create',    [CampaignController::class, 'create'])->name('campaigns.create');
        Route::post('/campaigns',          [CampaignController::class, 'store'])->name('campaigns.store');
        Route::get('/campaigns/{id}/edit', [CampaignController::class, 'edit'])->name('campaigns.edit');
        Route::put('/campaigns/{id}',      [CampaignController::class, 'update'])->name('campaigns.update');
        Route::delete('/campaigns/{id}',   [CampaignController::class, 'destroy'])->name('campaigns.destroy');
        Route::get('/campaigns/{id}',      [CampaignController::class, 'show'])->name('campaigns.show');
    });

});

require __DIR__.'/auth.php';