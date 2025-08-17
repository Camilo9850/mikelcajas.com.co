<?php

namespace App\Http\Controllers;

class ControladorPython extends Controller
{
    public function verificarPython()
    {
        $output = shell_exec('python3 '.base_path('verifica.py'));

        return response()->json([
            'resultado' => trim($output),
        ]);
    }
}
