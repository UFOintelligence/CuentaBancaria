<?php

use Illuminate\Support\Facades\Route; 
use Illuminate\Http\Request;
use App\Models\CuentaBancaria;
use App\Models\CuentaAhorro;

/*
|--------------------------------------------------------------------------
| RUTA PRINCIPAL (PÁGINA DE INICIO)
|--------------------------------------------------------------------------
| Cuando el usuario entra a la URL principal:
| http://127.0.0.1:8000/
| Se muestra la página donde podrá seleccionar qué actividad realizar.
*/
Route::get('/', function () {
    return view('inicio');
})->name('inicio');



/*
|--------------------------------------------------------------------------
| ACTIVIDAD 1 - CUENTA BANCARIA
|--------------------------------------------------------------------------
| Aquí se manejan las operaciones de depósito y retiro.
| Aplicamos Programación Orientada a Objetos sin base de datos.
*/

/* Mostrar el formulario */
Route::get('/cuenta_bancaria', function () {
    return view('cuenta_bancaria');
})->name('cuenta_bancaria.form');

/* Procesar los datos enviados desde el formulario */
Route::post('/cuenta_bancaria', function (Request $request) {

    // Instanciamos la cuenta con los datos ingresados por el usuario
    $cuenta = new CuentaBancaria(
        $request->numeroCuenta,
        $request->nombreTitular,
        $request->saldoInicial
    );

    // Realizar depósito si fue ingresado
    if($request->deposito){
        $cuenta->depositar($request->deposito);
    }

    // Realizar retiro si fue ingresado
    if($request->retiro){
        $cuenta->retirar($request->retiro);
    }

    // Obtener datos finales de la cuenta
    $resultado = $cuenta->mostrarDatos();

    // Devolver la misma vista mostrando el resultado
    return view('cuenta_bancaria', compact('resultado'));
})->name('cuenta_bancaria.procesar');



/*
|--------------------------------------------------------------------------
| ACTIVIDAD 2 - CUENTA DE AHORRO (HERENCIA)
|--------------------------------------------------------------------------
| Aquí demostramos el uso de herencia: CuentaAhorro hereda de CuentaBancaria
| y agrega comportamiento adicional: aplicar interés.
*/

/* Mostrar el formulario */
Route::get('/cuenta_ahorro', function () {
    return view('cuenta_ahorro');
})->name('cuenta_ahorro.form');

/* Procesar los datos enviados desde el formulario */
Route::post('/cuenta_ahorro', function (Request $request) {

    // Creamos la cuenta de ahorro con los datos ingresados
    $cuenta = new CuentaAhorro(
        $request->numeroCuenta,
        $request->nombreTitular,
        $request->saldoInicial,
        $request->tasaInteres
    );

    // Aplicamos el interés sobre el saldo
    $cuenta->aplicarInteres();

    // Datos listos para mostrar al usuario
    $resultado = $cuenta->mostrarDatos();

    // Retornamos la vista con el resultado
    return view('cuenta_ahorro', compact('resultado'));
})->name('cuenta_ahorro.procesar');
