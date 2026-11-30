<?php

use Illuminate\Support\Facades\Route;
use App\Models\Text;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JournalistController;
use App\Http\Controllers\AdminController;
use App\Models\Category;

Route::get('/', function () {
    $texts = Text::with(['category', 'author'])
        ->latest()
        ->paginate(10);

    return view('home', compact('texts'));
})->name('home');

Route::get('/categories', function () {
    $categories = Category::orderBy('name')->get();

    return view('categories', compact('categories'));
})->name('categories');

Route::get('/category/{category}', function (Category $category) {
    $texts = Text::with(['category', 'author'])
        ->where('category_id', $category->id)
        ->latest()
        ->paginate(10);

    return view('category', compact('texts', 'category'));
})->name('category');

Route::get('/register', [AuthController::class, 'registerForm'])
    ->name('register.form');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register');

Route::get('/login', [AuthController::class, 'loginForm'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.store');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

Route::middleware(['auth', 'role:journalist,admin'])->group(function () {
    Route::get('/journalist', [JournalistController::class, 'index'])
        ->name('journalist');

    Route::post('/journalist', [JournalistController::class, 'store'])
        ->name('journalist.store');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/texts/{text}/edit', [AdminController::class, 'editText'])
        ->name('admin.texts.edit');

    Route::put('/admin/texts/{text}', [AdminController::class, 'updateText'])
        ->name('admin.texts.update');
    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin');


    Route::put('/admin/users/{user}/role', [AdminController::class, 'updateRole'])
        ->name('admin.users.role');

    Route::post('/admin/users/{user}/toggle-block', [AdminController::class, 'toggleBlock'])
        ->name('admin.users.toggleBlock');


    Route::delete('/admin/texts/{text}', [AdminController::class, 'destroyText'])
        ->name('admin.texts.destroy');
    Route::post('/admin/categories', [AdminController::class, 'storeCategory'])
        ->name('admin.categories.store');

    Route::put('/admin/categories/{category}', [AdminController::class, 'updateCategory'])
        ->name('admin.categories.update');

    Route::delete('/admin/categories/{category}', [AdminController::class, 'destroyCategory'])
        ->name('admin.categories.destroy');
});