<?php
Route::get('/books', [App\Http\Controllers\Api\BookController::class, 'index']);
