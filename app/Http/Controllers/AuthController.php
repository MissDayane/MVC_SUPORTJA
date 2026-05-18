<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    private $users = [
        [
            'email' => 'admin@teste.com',
            'password' => '123456',
            'name' => 'Admin'
        ],
        [
            'email' => 'user@teste.com',
            'password' => '123456',
            'name' => 'Usuário'
        ]
    ];

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        foreach ($this->users as $user) {
            if (
                $user['email'] === $credentials['email'] &&
                $user['password'] === $credentials['password']
            ) {
                return redirect()->route('dashboard', [
                    'name' => $user['name'],
                    'email' => $user['email']
                ]);
            }
        }

        return back()->withErrors([
            'email' => 'Credenciais inválidas'
        ]);
    }
}