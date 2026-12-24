<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Employee\DashboardController as EmployeeDashboardController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout.get');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Public Customer Routes
Route::get('/', [\App\Http\Controllers\PublicPageController::class, 'home'])->name('home');

// Public Tracking Routes (No Auth Required)
Route::get('/track-order', [\App\Http\Controllers\Public\TrackingController::class, 'index'])->name('track-order');
Route::post('/track-order', [\App\Http\Controllers\Public\TrackingController::class, 'track'])->name('track-order.search');

// Guest Chat Routes (No Auth Required)
Route::get('/guest-chat', [\App\Http\Controllers\GuestChatController::class, 'index'])->name('guest-chat');
Route::post('/guest-chat/initiate', [\App\Http\Controllers\GuestChatController::class, 'initiate'])->name('guest-chat.initiate');
Route::get('/guest-chat/conversation', [\App\Http\Controllers\GuestChatController::class, 'getConversation'])->name('guest-chat.conversation');
Route::post('/guest-chat/send', [\App\Http\Controllers\GuestChatController::class, 'sendMessage'])->name('guest-chat.send');

// Midtrans Webhook (No Auth, No CSRF - called by Midtrans, verified by signature)
Route::post('/midtrans/notification', [\App\Http\Controllers\MidtransWebhookController::class, 'handle'])->name('midtrans.notification');
Route::post('/payment/webhook/midtrans', [\App\Http\Controllers\MidtransWebhookController::class, 'handle'])->name('payment.webhook.midtrans');

// Order form, open to visitors; an account is asked for when they submit
Route::get('/pesan', [\App\Http\Controllers\OrderFormController::class, 'show'])->name('order.form');
Route::post('/pesan', [\App\Http\Controllers\OrderFormController::class, 'store'])->middleware('throttle:20,1')->name('order.store');

// Public Pages
Route::get('/services', [\App\Http\Controllers\PublicPageController::class, 'services'])->name('services');
Route::get('/contact', [\App\Http\Controllers\PublicPageController::class, 'contact'])->name('contact');

Route::prefix('customer')->name('customer.')->group(function () {
    Route::get('/check-status', [\App\Http\Controllers\Customer\CheckStatusController::class, 'showForm'])->name('check-status');
    Route::post('/check-status', [\App\Http\Controllers\Customer\CheckStatusController::class, 'checkStatus'])->name('check-status.search');
});

// Protected Routes
Route::middleware(['auth'])->group(function () {
    // Admin Routes
    Route::middleware(['role:admin,owner'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        
        // Profile Management
        Route::get('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile/photo', [\App\Http\Controllers\Admin\ProfileController::class, 'deletePhoto'])->name('profile.delete-photo');
        
        // Customer Management
        Route::resource('customers', \App\Http\Controllers\Admin\CustomerController::class);
        Route::post('customers/{customer}/toggle-status', [\App\Http\Controllers\Admin\CustomerController::class, 'toggleStatus'])->name('customers.toggle-status');
        
        // Service Management
        Route::resource('services', \App\Http\Controllers\Admin\ServiceController::class);
        Route::post('services/{service}/toggle-status', [\App\Http\Controllers\Admin\ServiceController::class, 'toggleStatus'])->name('services.toggle-status');
        
        // Employee Management
        Route::resource('employees', \App\Http\Controllers\Admin\EmployeeController::class);
        
        // Order Management
        Route::resource('orders', \App\Http\Controllers\Admin\OrderController::class);
        Route::post('orders/{order}/update-weight', [\App\Http\Controllers\Admin\OrderController::class, 'updateWeight'])->name('orders.update-weight');
        Route::post('orders/{order}/generate-qris', [\App\Http\Controllers\Admin\OrderController::class, 'generateQris'])->name('orders.generate-qris');
        Route::post('orders/{order}/check-qris-status', [\App\Http\Controllers\Admin\OrderController::class, 'checkQrisStatus'])->name('orders.check-qris-status');
        
        Route::put('orders/{order}/employee', [\App\Http\Controllers\Admin\OrderController::class, 'assignEmployee'])->name('orders.assign-employee');
        
        // Order Weighing (New Flow)
        Route::get('orders/{order}/weigh', [\App\Http\Controllers\Admin\OrderWeighingController::class, 'show'])->name('orders.weigh');
        Route::post('orders/{order}/weigh', [\App\Http\Controllers\Admin\OrderWeighingController::class, 'store'])->name('orders.weigh.store');
        
        // Payment Management
        Route::resource('payments', \App\Http\Controllers\Admin\PaymentController::class);
        
        // Payment Methods Management
        Route::resource('payment-methods', \App\Http\Controllers\Admin\PaymentMethodController::class);
        Route::post('payment-methods/{paymentMethod}/toggle-status', [\App\Http\Controllers\Admin\PaymentMethodController::class, 'toggleStatus'])->name('payment-methods.toggle-status');
        
        // Reports
        Route::get('reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
        Route::post('reports/export', [\App\Http\Controllers\Admin\ReportController::class, 'export'])->name('reports.export');
        
        // Live Chat
        Route::get('/live-chat', [\App\Http\Controllers\Admin\LiveChatController::class, 'index'])->name('live-chat.index');
        Route::get('/live-chat/conversations', [\App\Http\Controllers\Admin\LiveChatController::class, 'getConversations'])->name('live-chat.conversations');
        Route::get('/live-chat/conversations/{conversation}', [\App\Http\Controllers\Admin\LiveChatController::class, 'getConversation'])->name('live-chat.conversation');
        Route::post('/live-chat/conversations/{conversation}/send', [\App\Http\Controllers\Admin\LiveChatController::class, 'sendMessage'])->name('live-chat.send');
        Route::patch('/live-chat/conversations/{conversation}/status', [\App\Http\Controllers\Admin\LiveChatController::class, 'updateStatus'])->name('live-chat.update-status');
        
        // Home page: text, contact details, before/after photos, testimonials
        Route::prefix('homepage')->name('homepage.')->controller(\App\Http\Controllers\Admin\HomepageController::class)->group(function () {
            Route::get('/', 'edit')->name('edit');
            Route::put('/', 'update')->name('update');
            Route::post('results', 'storeResult')->name('results.store');
            Route::post('results/{result}/toggle', 'toggleResult')->name('results.toggle');
            Route::delete('results/{result}', 'destroyResult')->name('results.destroy');
            Route::post('testimonials', 'storeTestimonial')->name('testimonials.store');
            Route::post('testimonials/{testimonial}/toggle', 'toggleTestimonial')->name('testimonials.toggle');
            Route::delete('testimonials/{testimonial}', 'destroyTestimonial')->name('testimonials.destroy');
        });

        // Banner Management
        Route::resource('banners', \App\Http\Controllers\Admin\BannerController::class);
        Route::post('banners/{banner}/toggle-status', [\App\Http\Controllers\Admin\BannerController::class, 'toggleStatus'])->name('banners.toggle-status');

        // Auth Slider Management
        Route::resource('auth-sliders', \App\Http\Controllers\Admin\AuthSliderController::class);
        Route::post('auth-sliders/{authSlider}/toggle-status', [\App\Http\Controllers\Admin\AuthSliderController::class, 'toggleStatus'])->name('auth-sliders.toggle-status');
        
        // Unified Content Management (Banners + Sliders)
        Route::prefix('content')->name('content.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\ContentController::class, 'index'])->name('index');
            
            // Banner routes
            Route::post('banner', [\App\Http\Controllers\Admin\ContentController::class, 'storeBanner'])->name('banner.store');
            Route::get('banner/{banner}/edit', [\App\Http\Controllers\Admin\ContentController::class, 'editBannerApi'])->name('banner.edit');
            Route::put('banner/{banner}', [\App\Http\Controllers\Admin\ContentController::class, 'updateBanner'])->name('banner.update');
            Route::delete('banner/{banner}', [\App\Http\Controllers\Admin\ContentController::class, 'destroyBanner'])->name('banner.destroy');
            Route::post('banner/{banner}/toggle', [\App\Http\Controllers\Admin\ContentController::class, 'toggleBannerStatus'])->name('banner.toggle');
            
            // Slider routes
            Route::post('slider', [\App\Http\Controllers\Admin\ContentController::class, 'storeSlider'])->name('slider.store');
            Route::get('slider/{slider}/edit', [\App\Http\Controllers\Admin\ContentController::class, 'editSliderApi'])->name('slider.edit');
            Route::put('slider/{slider}', [\App\Http\Controllers\Admin\ContentController::class, 'updateSlider'])->name('slider.update');
            Route::delete('slider/{slider}', [\App\Http\Controllers\Admin\ContentController::class, 'destroySlider'])->name('slider.destroy');
            Route::post('slider/{slider}/toggle', [\App\Http\Controllers\Admin\ContentController::class, 'toggleSliderStatus'])->name('slider.toggle');
        });
        
        // Inventory Management
        Route::resource('inventory', \App\Http\Controllers\Admin\InventoryController::class);
        
        // Promo Banners
        Route::resource('promo-banners', \App\Http\Controllers\Admin\PromoBannerController::class);
        Route::post('promo-banners/{promoBanner}/toggle', [\App\Http\Controllers\Admin\PromoBannerController::class, 'toggleStatus'])->name('promo-banners.toggle');
        
        // Communication Center (Live Chat + Notifications)
        Route::get('communication', [\App\Http\Controllers\Admin\CommunicationController::class, 'index'])->name('communication.index');
        
        // Notifications Blast
        Route::get('notifications', [\App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('notifications.index');
        Route::get('notifications/create', [\App\Http\Controllers\Admin\NotificationController::class, 'create'])->name('notifications.create');
        Route::post('notifications', [\App\Http\Controllers\Admin\NotificationController::class, 'store'])->name('notifications.store');

    });
    
    // Admin home redirect
    Route::middleware(['role:admin,owner'])->get('/admin', function () {
        return redirect()->route('admin.dashboard');
    })->name('admin.home');

    // Employee Routes
    Route::middleware(['role:employee'])->prefix('employee')->name('employee.')->group(function () {
        Route::get('/dashboard', [EmployeeDashboardController::class, 'index'])->name('dashboard');
        Route::get('/orders/today', [\App\Http\Controllers\Employee\OrderController::class, 'today'])->name('orders.today');
        Route::resource('orders', \App\Http\Controllers\Employee\OrderController::class)->only(['index', 'show']);
        
        // Payment - Mark COD as Paid
        Route::post('/payments/{payment}/mark-paid', [\App\Http\Controllers\Employee\PaymentController::class, 'markAsPaid'])->name('payments.mark-paid');
    });

    // Customer Routes
    Route::middleware(['role:customer'])->prefix('customer')->name('customer.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Customer\DashboardController::class, 'index'])->name('dashboard');
        
        // Orders
        Route::get('/orders', [\App\Http\Controllers\Customer\OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/create', [\App\Http\Controllers\Customer\OrderController::class, 'create'])->name('orders.create');
        Route::get('/orders/{order}', [\App\Http\Controllers\Customer\OrderController::class, 'show'])->name('orders.show');
        Route::get('/orders/{order}/invoice', [\App\Http\Controllers\Customer\OrderController::class, 'invoice'])->name('orders.invoice');
        Route::post('/orders/{order}/cancel', [\App\Http\Controllers\Customer\OrderController::class, 'cancel'])->name('orders.cancel');
        
        // Profile
        Route::get('/profile', [\App\Http\Controllers\Customer\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [\App\Http\Controllers\Customer\ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [\App\Http\Controllers\Customer\ProfileController::class, 'updatePassword'])->name('profile.password');
        Route::delete('/profile/photo', [\App\Http\Controllers\Customer\ProfileController::class, 'deletePhoto'])->name('profile.delete-photo');
        
        // Notifications
        Route::get('/notifications', [\App\Http\Controllers\Customer\NotificationController::class, 'index'])->name('notifications');
        Route::post('/notifications/{id}/read', [\App\Http\Controllers\Customer\NotificationController::class, 'markAsRead'])->name('notifications.read');
        Route::post('/notifications/read-all', [\App\Http\Controllers\Customer\NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
        
        // Addresses
        Route::resource('addresses', \App\Http\Controllers\Customer\AddressController::class);
        Route::put('/addresses/{address}/set-default', [\App\Http\Controllers\Customer\AddressController::class, 'setDefault'])->name('addresses.set-default');
        
        // Payment (Midtrans)
        Route::get('/orders/{order}/payment', [\App\Http\Controllers\Customer\PaymentController::class, 'show'])->name('orders.payment');
        Route::get('/payment/finish', [\App\Http\Controllers\Customer\PaymentController::class, 'finish'])->name('payment.finish');
        Route::get('/payment/unfinish', [\App\Http\Controllers\Customer\PaymentController::class, 'unfinish'])->name('payment.unfinish');
        Route::get('/payment/error', [\App\Http\Controllers\Customer\PaymentController::class, 'error'])->name('payment.error');
        
        // Payment Methods - Generate Payment
        Route::get('/orders/{order}/payment/qris', [\App\Http\Controllers\Customer\PaymentController::class, 'generateQrisPayment'])->name('orders.pay.qris');
        Route::get('/orders/{order}/payment/va', [\App\Http\Controllers\Customer\PaymentController::class, 'generateVaPayment'])->name('orders.pay.va');
        Route::get('/orders/{order}/payment/cod', [\App\Http\Controllers\Customer\PaymentController::class, 'selectCod'])->name('orders.pay.cod');
        
        // Payment Methods - Show Payment Page
        Route::get('/orders/{order}/payment/qris/show', [\App\Http\Controllers\Customer\PaymentController::class, 'showQrisPayment'])->name('orders.show-qris-payment');
        Route::get('/orders/{order}/payment/va/show', [\App\Http\Controllers\Customer\PaymentController::class, 'showVaPayment'])->name('orders.show-va-payment');
        
        // Payment Status Check
        Route::post('/orders/{order}/reset-payment', [\App\Http\Controllers\Customer\PaymentController::class, 'resetPaymentMethod'])->name('orders.reset-payment');
        Route::get('/orders/{order}/check-payment-status', [\App\Http\Controllers\Customer\PaymentController::class, 'checkPaymentStatus'])->name('orders.check-payment-status');
        
        // Chat
        Route::get('/chat/conversation', [\App\Http\Controllers\Customer\ChatController::class, 'getConversation'])->name('chat.conversation');
        Route::post('/chat/send', [\App\Http\Controllers\Customer\ChatController::class, 'sendMessage'])->name('chat.send');
    });

    // Default redirect based on role
    Route::get('/dashboard', function () {
        $user = auth()->user();
        
        switch ($user->role) {
            case 'admin':
            case 'owner':
                return redirect()->route('admin.dashboard');
            case 'employee':
                return redirect()->route('employee.dashboard');
            case 'customer':
                return redirect()->route('customer.dashboard');
            default:
                return redirect()->route('login');
        }
    });
});
