<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ViewPageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
  Route::controller(ViewPageController::class,)->group(function(){
       Route::get('/','index')->name('/');
       Route::get('/about','about');
        Route::get('/articles','article');
        Route::get('/category','category');

       Route::get('/contact','contact');
       Route::get('/register','register');
  });



// Route::get('/', [AuthenticatedSessionController::class,"create"]);
// Route::get('posts.search', [PostController::class,"search"]);

// Route::get('/dashboard', [DashboardController::class,'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
   Route::resource('comments',CommentController::class);

});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');
      Route::resource('posts',PostController::class);
      Route::resource('categories',CategoryController::class);
      Route::get('users',[UserController::class,'index'])->name('users.index');
      Route::put('/users',[UserController::class,'update'])->name('users.update');
      Route::delete('/users/{user}',[UserController::class,'destroy'])->name('users.destroy');
      Route::patch('posts/{post}/publish',[PostController::class,'publish'])->name('posts.publish');
      Route::patch('posts/{post}/submit',[PostController::class,'submit'])->name('posts.submit');
      Route::patch('posts/{post}/unpublish',[PostController::class,'unpublish'])->name('posts.unpublish');
     Route::patch('posts/{post}/draft',[PostController::class,'revert'])->name('posts.revert');




});

require __DIR__.'/auth.php';
