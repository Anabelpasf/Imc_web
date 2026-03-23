<?php

namespace App\Http\Controllers;

abstract class Controller
{
    
public function calcular(Request $request)
{
    $peso = $request->peso;
    $altura = $request->altura;

    $imc = $peso / ($altura * $altura);

    if ($imc < 18.5) {
        $classificacao = "Abaixo do peso";
    } elseif ($imc > 18.5 && $imc < 25) {
        $classificacao = "Normal";
    } elseif ($imc > 25 && $imc < 30) {
        $classificacao = "Sobrepeso";
    } else {
        $classificacao = "Obesidade";
    }

    return view('resultado', compact('calculoimc', 'classificacao'));
}
}
