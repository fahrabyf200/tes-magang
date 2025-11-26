<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Http\Controllers\InternshipController;



Route::get('/login', function () {
    return view('login');
});

Route::post('/login', function (Request $request) {

    $email = $request->email;
    $password = $request->password;

    // ADMIN LOGIN
    if ($email == 'admin@gmail.com' && $password == 'admin123') {
        Session::put('role', 'admin');
        return redirect('/admin');
    }

    // GUEST LOGIN
    if ($password == 'guest123') {
        Session::put('role', 'guest');
        return redirect('/');
    }

    return back()->with('error','Email atau Password salah!');
});

Route::get('/logout', function () {
    Session::flush();
    return redirect('/login');
});


Route::get('/', function () {

    if (session('role') != 'guest') {
        return redirect('/login');
    }

    return app(InternshipController::class)->index();
});

Route::post('/apply/{id}', function ($id, Request $request) {

    if (session('role') != 'guest') {
        return redirect('/login');
    }

    return app(InternshipController::class)->apply($request, $id);
});



Route::get('/admin', function () {

    if (session('role') != 'admin') {
        return redirect('/login');
    }

    return app(InternshipController::class)->admin();
});

Route::get('/approve/{id}', function ($id) {

    if (session('role') != 'admin') {
        return redirect('/login');
    }

    return app(InternshipController::class)->approve($id);
});

Route::get('/reject/{id}', function ($id) {

    if (session('role') != 'admin') {
        return redirect('/login');
    }

    return app(InternshipController::class)->reject($id);
});
