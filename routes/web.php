<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/* =======================
   HALAMAN AWAL (WELCOME)
======================= */
Route::get('/', function () {
    return view('welcome');
});

/* =======================
   REGISTER
======================= */
Route::get('/register', function () {
    return view('auth.register');
})->name('register')->middleware('guest');

Route::post('/register', function (Request $request) {

    $request->validate([
        'nama' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'username' => 'required|unique:users,username',
        'password' => 'required|min:6',
    ]);

    User::create([
        'name' => $request->nama,
        'email' => $request->email,
        'username' => $request->username,
        'password' => Hash::make($request->password),
    ]);

    return redirect()->route('login')->with('success', 'Berhasil daftar');
});

/* =======================
   LOGIN
======================= */
Route::get('/login', function () {
    return view('auth.login');
})->name('login')->middleware('guest');

Route::post('/login', function (Request $request) {

    $request->validate([
        'username' => 'required',
        'password' => 'required'
    ]);

    $loginField = filter_var($request->username, FILTER_VALIDATE_EMAIL)
        ? 'email'
        : 'username';

    if (Auth::attempt([
        $loginField => $request->username,
        'password' => $request->password
    ])) {
        $request->session()->regenerate();
        return redirect()->route('dashboard');
    }

    return back()->withErrors([
        'username' => 'Username atau password salah'
    ]);
});

/* =======================
   DASHBOARD (HARUS LOGIN)
======================= */
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard')->middleware('auth');

/* =======================
   LOGOUT
======================= */
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');