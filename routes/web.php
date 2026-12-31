<?php

use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/members');

// get to use all functions of the controller
Route::resource('members', MemberController::class);
