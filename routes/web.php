<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Frontend\FrontendController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::routes();


Route::get('/',[FrontendController::class,'index']);

Route::get('tutorial/{category_slug}',[FrontendController::class,'viewCategoryPost']);

Route::get('tutorial/{category_slug}/{post_slug}',[FrontendController::class,'viewPost']);






Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


Route::get('/dashboard',[DashboardController::class,'index']);

//Category
Route::middleware(['auth'])->group(function () {

Route::get('/category',[CategoryController::class,'index']);

Route::get('/add_category',[CategoryController::class,'create']);

Route::post('/add_category',[CategoryController::class,'store']);

Route::get('/edit_category/{id}',[CategoryController::class,'edit']);

Route::put('/update_category/{id}',[CategoryController::class,'update']);

Route::get('/delete_category/{id}',[CategoryController::class,'destroy']);


//posts


Route::get('/posts',[PostController::class,'index']);

Route::get('/add_post',[PostController::class,'create']);

Route::post('/add_post',[PostController::class,'store']);

Route::get('/edit_post/{id}',[PostController::class,'edit']);

Route::put('/update_post/{id}',[PostController::class,'update']);

Route::get('/delete_post/{id}',[PostController::class,'destroy']);

});
//user 

Route::get('/users',[UserController::class,'index']);

Route::get('/edit_user/{id}',[UserController::class,'edit']);

Route::put('/update_user/{id}',[UserController::class,'update']);



























