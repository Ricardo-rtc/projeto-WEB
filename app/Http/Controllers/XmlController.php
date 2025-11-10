<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Objeto;

class XmlController extends Controller
{
    //pegar todos os dados e gerar um XML
    public function gerarXml()
    {
        //buscar registros no banco de dados
        $dados = Objeto::all(); //equivale SELECT * FROM tabela
        // print_r($dados);

        //retornar a view com os dados

        return response()->view('data-xml', ['registros' => $dados])->header('Content-Type', 'application/xml');
    }
}
