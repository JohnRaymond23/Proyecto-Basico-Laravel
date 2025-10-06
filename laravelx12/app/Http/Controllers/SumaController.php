<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SumaController extends Controller
{
    //
    public function index() {
        return view('suma', ['answer' => null]);
    }

    public function suma(Request $request) {
        $resultado = $request->input('num1') + $request->input('num2');
        return view('suma', ['answer' => $resultado]);
    } 

}
