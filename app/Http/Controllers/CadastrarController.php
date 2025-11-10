<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Objeto;

class CadastrarController extends Controller
{
    // Regra de negócio: validar e persistir dados
    public function salvar(Request $request)
    {
        $request->validate(
            [
                'linha' => 'required|min:3|max:50',
                'data' => 'required|date',
                'booleano' => 'required|boolean',
                'decimal' => 'required|decimal:2',
                'inteiro' => 'required|integer',
            ],
            [
                "linha.required" => "O campo 'Texto curto' deve ser preenchido",
                "linha.min" => "O campo 'Texto curto' deve ter no mínimo 3 caracteres",
                "linha.max" => "O campo 'Texto curto' deve ter no máximo 50 caracteres",
                "data.required" => "O campo 'Data' deve ser preenchido",
                "data.date" => "A data deve ser válida",
                "booleano.required" => "O campo 'Booleano' deve ter uma seleção",
                "booleano.boolean" => "O valor deve ser 'booleano'",
                "decimal.required" => "O campo 'Decimal' deve ser preenchido",
                "decimal.decimal" => "O campo 'Decimal' deve ser um número com duas casas decimais",
                "inteiro.required" => "O campo 'Inteiro' deve ser preenchido",
                "inteiro.integer" => "O campo 'Inteiro' deve ser um número inteiro"
            ]
        );
        $objeto = new Objeto();
        $objeto->fill($request->all());
        $objeto->save();
        // dd($request);
        return view('cadastrosalvo');
    }
}
