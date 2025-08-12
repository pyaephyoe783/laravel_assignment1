<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Static

Route::get('/user', function () {
    return "This is static route";
});

// Dynamic

Route::get('/dynamic/{id}', function ($id) {
    return "This is Dynamic route $id";
});

// Naming

Route::get('/username', function () {
    return "This is naming";
})->name('coner');

Route::get('/total/{num1}/{num2}', function ($num1, $num2) {
    $sum = $num1 + $num2;
    return "The Total amount is $sum";
})->name('totalPrice');

// Redirect

Route::get('/naming', function () {
    return redirect()->route('coner');
});

Route::get('/calculate', function () {
    return redirect()->route('totalPrice', ['num1' => 1000, 'num2' => 2000]);
});

// Group Route

Route::prefix('/admin')->group(function () {
    Route::get('/dashboard', function () {
        return 'Admin Dashboard';
    });
    Route::get('/users', function () {
        return 'Users Dashboard';
    });
});

?>
