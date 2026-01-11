<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;

use App\Http\Controllers\JobController;

use App\Models\Job;
use App\Models\Blog;

// for form view
Route::get('/',[SiteController::class,'formView'])->name('viewForm');


// for form data
Route::post('/data-store',[JobController::class,'dataStore'])->name('dataStore');

// for data view
Route::get('/data-view',[SiteController::class,'dataView'])->name('dataView');

// for data edit
Route::get('/data-edit/{job}',[SiteController::class,'dataEdit'])->name('editData');

// for update data
Route::post('/data-update/{job}',[SiteController::class,'dataUpdate'])->name('updateData');

// for delete data
Route::get('/data-delete/{job}',[SiteController::class,'dataDelete'])->name('deleteData'); 

// for blogs
Route::get('/create-blog-form',[SiteController::class,'blogs'])->name('createBlogForm');

// for blog store
Route::post('/blog-store',[JobController::class,'blogsStore'])->name('blog-store');