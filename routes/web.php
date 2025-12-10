<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->middleware('auth');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

// Language Switcher Route 言語切替用ルートだよ
Route::get('language/{locale}', function ($locale) {
    app()->setLocale($locale);
    session()->put('locale', $locale);

    return redirect()->back();
});

// 投稿データの作成と保存
Route::get('post/create', [PostController::class, 'create']); //->middleware(['auth','admin']);
Route::post('post', [PostController::class, 'store'])->name('post.store');
Route::get('post', [PostController::class, 'index'])->name('post.index');
//個別表示
Route::get('post/show/{post}', [PostController::class, 'show'])->name('post.show');
// 編集
Route::get('post/{post}/edit', [PostController::class, 'edit'])->name('post.edit');
//更新
Route::patch('post/{post}', [PostController::class, 'update'])->name('post.update');
//削除
Route::delete('post/{post}', [PostController::class, 'destroy'])->name('post.destroy');
