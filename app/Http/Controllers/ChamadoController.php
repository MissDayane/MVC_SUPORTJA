<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChamadoController extends Controller
{

    // Simulação de banco de dados em memória
    private static $chamados = [];

    //CRUD CHAMADOS

     public function index(Request $request)
        {
            $name = $request->query('name');
            $email = $request->query('email');

            if (!$name || !$email) {
                return redirect('/login');
            }

            return view('dashboard', [
                'user' => compact('name', 'email'),
                'chamados' => self::$chamados
            ]);
        }
    // STORE (criar chamado)
    






}
