<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Models\User;

// 1. الصفحة الرئيسية: تعرض الفورم فقط
Route::get('/', function () {
    return view('register');
});

// 2. رابط الحفظ
Route::post('/save-user', [UserController::class, 'saveUser']);

// 3. صفحة عرض البطاقات فقط (بدون الفورم)
Route::get('/profiles', function () {
    $users = User::with('profile')->get();
    return view('profiles', compact('users'));
});
