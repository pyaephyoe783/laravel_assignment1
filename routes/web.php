<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;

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

Route::get('/login', function () {
    return "Please login here.";
})->name('login');

Route::middleware('auth')->group(function(){
    Route::get('/profile',function(){
        return "User Profile - only logged in users";
    });
    Route::get('/setting',function(){
        return 'User Setting - only logged in users';
    });
});

Route::prefix('auth')->middleware('auth')->group(function(){
    Route::get('/profile',function(){
        return "User Profile - only logged in users";
    });
    Route::get('/setting',function(){
        return 'User Setting - only logged in users';
    });
});


Route::get('/articles',function(){
    return view('articles.hello',['num1'=>1000,'num2'=>2000]);
});

Route::get('/fruits',function(){
    $fruits = ['apple','mango','bnana','orange'];
    return view('articles.fruits',['fruits'=>$fruits]);
});

Route::get('/colors',function(){
    $colors = ['red','green','blue','gary'];
    return view('articles.colors', ['colors'=> $colors]);
});

Route::get('/students',function(){
    $students = [
        ['name' => 'Aung', 'age' => 25],
        ['name' => 'Su', 'age' => 22],
        ['name' => 'Mya', 'age' => 30],
    ];
    return view('articles.students',['students'=>$students]);
});

Route::get('/cars',function(){
    return view('articles.cars');
});

Route::get('/articles',[CategoryController::class,'index']);




