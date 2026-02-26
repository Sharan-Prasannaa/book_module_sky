<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;


Route::get('/get-books-by-category/{category}', [BookController::class, 'booksByCategory']);
