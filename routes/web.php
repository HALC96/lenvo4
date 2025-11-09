<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Shop\CategoryController;
use App\Http\Controllers\Shop\ProductController;
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\CheckoutController;
use App\Http\Controllers\Shop\PaymentController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BlogCommentController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Praticien\AppointmentController as PraticienAppointmentController;
use App\Http\Controllers\Praticien\PatientController as PraticienPatientController;
use App\Http\Controllers\Praticien\NoteController as PraticienNoteController;
use App\Http\Controllers\Praticien\PlanningController as PraticienPlanningController;

// Route d'accueil
Route::get('/', [HomeController::class, 'index'])->name('home');

// Route pour les consultations
Route::get('/consultations', [AppointmentController::class, 'publicIndex'])->name('consultations');
Route::post('/consultations', [AppointmentController::class, 'store'])->name('consultations.store')->middleware('auth');

// Routes pour le blog public
Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('index');
    Route::get('/{slug}', [BlogController::class, 'show'])->name('show');
    Route::post('/{post}/comment', [BlogController::class, 'storeComment'])->name('comment.store')->middleware('auth');
});

// Routes protégées avec Jetstream
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    // Dashboard par défaut
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Dashboard Admin avec gestion produits/catégories
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // Routes de gestion admin
        Route::resource('products', AdminProductController::class);
        Route::patch('products/{product}/toggle', [AdminProductController::class, 'toggle'])->name('products.toggle');
        Route::resource('categories', AdminCategoryController::class);
        Route::resource('orders', AdminOrderController::class);
        Route::resource('users', AdminUserController::class);

        // Routes supplémentaires pour les utilisateurs (fonctions praticien)
        Route::get('users/{user}/appointments', [AdminUserController::class, 'appointments'])->name('users.appointments');
        Route::get('users/{user}/patients', [AdminUserController::class, 'patients'])->name('users.patients');
        Route::get('users/{user}/notes', [AdminUserController::class, 'notes'])->name('users.notes');
        Route::get('users/{user}/planning', [AdminUserController::class, 'planning'])->name('users.planning');

        // Routes pour le blog
        Route::resource('blog', AdminBlogController::class);
        Route::get('blog/{post}/comments', [AdminBlogController::class, 'comments'])->name('blog.comments');
        Route::resource('blog-categories', BlogCategoryController::class);
        
        Route::prefix('blog-comments')->name('blog-comments.')->group(function () {
            Route::get('/', [BlogCommentController::class, 'index'])->name('index');
            Route::get('/create', [BlogCommentController::class, 'create'])->name('create');
            Route::post('/', [BlogCommentController::class, 'store'])->name('store');
            Route::get('/{comment}', [BlogCommentController::class, 'show'])->name('show');
            Route::patch('/{comment}/approve', [BlogCommentController::class, 'approve'])->name('approve');
            Route::delete('/{comment}', [BlogCommentController::class, 'destroy'])->name('destroy');
        });
    }); // Fermeture du groupe admin
    
    // Routes pour les praticiens
    Route::middleware(['praticien'])->prefix('praticien')->name('praticien.')->group(function () {
        // Dashboard
        Route::get('/dashboard', function () {
            return view('praticien.dashboard');
        })->name('dashboard');
        
        // Gestion des rendez-vous
        Route::resource('appointments', PraticienAppointmentController::class);
        Route::patch('appointments/{appointment}/confirm', [PraticienAppointmentController::class, 'confirm'])->name('appointments.confirm');
        Route::patch('appointments/{appointment}/complete', [PraticienAppointmentController::class, 'complete'])->name('appointments.complete');
        Route::patch('appointments/{appointment}/cancel', [PraticienAppointmentController::class, 'cancel'])->name('appointments.cancel');
        
        // Gestion des patients
        Route::resource('patients', PraticienPatientController::class);
        Route::get('patients/{patient}/notes', [PraticienPatientController::class, 'notes'])->name('patients.notes');
        Route::post('patients/{patient}/notes', [PraticienPatientController::class, 'saveNotes'])->name('patients.saveNotes');
        
        // Gestion des notes
        Route::resource('notes', PraticienNoteController::class);
        
        // Planning
        Route::get('/planning', [PraticienPlanningController::class, 'index'])->name('planning');
        Route::get('/planning/day', [PraticienPlanningController::class, 'day'])->name('planning.day');
        Route::get('/planning/week', [PraticienPlanningController::class, 'week'])->name('planning.week');
    });

    // Routes de la boutique
    Route::prefix('shop')->name('shop.')->group(function () {
        // Routes des produits et catégories
        Route::get('/', [ProductController::class, 'index'])->name('index');
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');
        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
        
        // Routes du panier
        Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
        Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
        Route::patch('/cart/update', [CartController::class, 'update'])->name('cart.update');
        Route::delete('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
        Route::get('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
        
        // Routes de commande et paiement
        Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
        Route::get('/checkout/confirmation/{order}', [CheckoutController::class, 'confirmation'])->name('checkout.confirmation');
        
        // Routes pour les méthodes de paiement
        Route::prefix('payment')->name('payment.')->group(function () {
            Route::get('/card/{order}', [PaymentController::class, 'card'])->name('card');
            Route::get('/paypal/{order}', [PaymentController::class, 'paypal'])->name('paypal');
            Route::get('/bank-transfer/{order}', [PaymentController::class, 'bankTransfer'])->name('bank_transfer');
            Route::get('/mobile/{order}', [PaymentController::class, 'mobile'])->name('mobile');
            
            // Ajout de la route pour confirmer un paiement
            Route::post('/confirm/{order}', [PaymentController::class, 'confirm'])->name('confirm');
        });
    });
}); // Fermeture du groupe middleware auth