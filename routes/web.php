<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

//rotas do site

Route::get('/', function () {
    return view('index');
})->name('home');

Route::get('/sobre', function () {
    return view('sobrenos');
})->name('sobrenos');

Route::get('/nossosclientes', function () {
    return view('nossosclientes');
})->name('nossosclientes');

Route::get('/contato', function () {
    return view('contato');
})->name('contato');

//rotas do sistema interna

Route::get('/login', function () {
    return view('login');
});

Route::post('/login', [AuthController::class, 'login']);
Route::get('/dashboard', function (Request $request) {

    $data = $request->validate([
        'name' => ['required'],
        'email' => ['required', 'email']
    ]);

    return view('dashboard', [
        'user' => $data
    ]);

})->name('dashboard');

Route::get('/historico', function (Request $request) {

    $name = $request->query('name');
    $email = $request->query('email');

    if (!$name || !$email) {
        return redirect('/login');
    }

    return view('historico', [
        'user' => [
            'name' => $name,
            'email' => $email
        ]
    ]);
});

Route::get('/configuracoes', function (Request $request) {
    $name = $request->query('name');
    $email = $request->query('email');

    if (!$name || !$email) {
        return redirect('/login');
    }

    return view('configuracoes', [
        'user' => compact('name', 'email')
    ]);
});

Route::get('/clientes', function (Request $request) {
    $name = $request->query('name');
    $email = $request->query('email');

    if (!$name || !$email) {
        return redirect('/login');
    }

    return view('clientes', [
        'user' => compact('name', 'email')
    ]);
});