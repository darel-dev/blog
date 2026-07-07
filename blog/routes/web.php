<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\PasswordController;
use App\Http\Controllers\User\FavoriteController as UserFavoriteController;
use App\Http\Controllers\User\CommentController as UserCommentController;
use App\Http\Controllers\User\NewsletterController as UserNewsletterController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\BlogController;
use App\Http\Controllers\Public\PostController;
use App\Http\Controllers\Public\CommentController;
use App\Http\Controllers\Public\FavoriteController;
use App\Http\Controllers\Public\NewsletterController;
use App\Http\Controllers\Public\ContactController;
use App\Models\Post;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Public Blog & Post Routes
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/posts/{post:slug}', [PostController::class, 'show'])->name('post.show');

// Public Contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Add these public routes
Route::get('/sitemap.xml', [\App\Http\Controllers\Public\SitemapController::class, 'index'])->name('sitemap');

Route::get('/about', [\App\Http\Controllers\Public\PageController::class, 'about'])->name('about');

Route::get('/privacy-policy', [\App\Http\Controllers\Public\PageController::class, 'privacy'])->name('privacy');
Route::get('/terms-conditions', [\App\Http\Controllers\Public\PageController::class, 'terms'])->name('terms');

// Public Newsletter
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');
Route::get('/newsletter/unsubscribe/{token}', [NewsletterController::class, 'unsubscribe'])->name('newsletter.unsubscribe');

// Temporary Search API for Navbar
Route::get('/api/search', function (\Illuminate\Http\Request $request) {
    $query = $request->get('q');
    return Post::where('title', 'like', "%{$query}%")
        ->where('status', 'published')
        ->take(5)
        ->get(['title', 'slug']);
})->name('api.search');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');

    // Password Reset Routes
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

// Public Authenticated Actions (Favorites & Comments)
Route::middleware('auth')->group(function () {
    Route::post('/posts/{post}/favorite', [FavoriteController::class, 'toggle'])->name('post.favorite');
});

Route::post('/posts/{post:slug}/comments', [CommentController::class, 'store'])->name('comment.store');

// General Auth Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');
    
    // Email Verification Routes
    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (\Illuminate\Foundation\Auth\EmailVerificationRequest $request) {
        $request->fulfill();
        return redirect()->route('home')->with('success', 'Email verified successfully!');
    })->middleware(['signed'])->name('verification.verify');

    Route::post('/email/verification-notification', function (\Illuminate\Http\Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('success', 'Verification link sent!');
    })->middleware(['throttle:6,1'])->name('verification.send');
});

// Admin Routes
// Admin Routes
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Analytics
    Route::get('/analytics', [\App\Http\Controllers\Admin\AnalyticsController::class, 'index'])->name('analytics.index');

    // Categories & Tags
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class)->except('show');
    Route::resource('tags', \App\Http\Controllers\Admin\TagController::class)->except('show');

    // Posts
    Route::resource('posts', \App\Http\Controllers\Admin\PostController::class)->except('show');

    // Comments
    Route::get('/comments', [\App\Http\Controllers\Admin\CommentController::class, 'index'])->name('comments.index');
    Route::post('/comments/{comment}/status/{status}', [\App\Http\Controllers\Admin\CommentController::class, 'updateStatus'])->name('comments.updateStatus');
    Route::delete('/comments/{comment}', [\App\Http\Controllers\Admin\CommentController::class, 'destroy'])->name('comments.destroy');

    // Users
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->except('show', 'create', 'store');

    // Newsletter
    Route::get('/newsletter', [\App\Http\Controllers\Admin\NewsletterController::class, 'index'])->name('newsletter.index');
    Route::delete('/newsletter/{subscriber}', [\App\Http\Controllers\Admin\NewsletterController::class, 'destroy'])->name('newsletter.destroy');

    // Contact Messages
    Route::get('/contact-messages', [\App\Http\Controllers\Admin\ContactMessageController::class, 'index'])->name('contact-messages.index');
    Route::get('/contact-messages/{message}', [\App\Http\Controllers\Admin\ContactMessageController::class, 'show'])->name('contact-messages.show');
    Route::delete('/contact-messages/{message}', [\App\Http\Controllers\Admin\ContactMessageController::class, 'destroy'])->name('contact-messages.destroy');

    // Settings
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
});

// User Dashboard Routes
Route::middleware(['auth', 'verified'])->prefix('dashboard')->name('user.')->group(function () {
    Route::get('/', [UserDashboardController::class, 'index'])->name('dashboard');
    
    // Profile & Password
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');

    // User Activity
    Route::get('/favorites', [UserFavoriteController::class, 'index'])->name('favorites.index');
    Route::delete('/favorites/{post}', [UserFavoriteController::class, 'destroy'])->name('favorites.destroy');

    Route::get('/comments', [UserCommentController::class, 'index'])->name('comments.index');
    Route::delete('/comments/{comment}', [UserCommentController::class, 'destroy'])->name('comments.destroy');

    Route::get('/newsletter', [UserNewsletterController::class, 'index'])->name('newsletter.index');
    Route::post('/newsletter', [UserNewsletterController::class, 'update'])->name('newsletter.update');
});