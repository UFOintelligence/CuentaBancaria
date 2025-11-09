<?php

namespace App\Models;

// No heredamos de Model porque esta clase no usa base de datos,
// solo la usamos para aplicar Programación Orientada a Objetos.

class CuentaBancaria
{
    // Atributos privados: solo se pueden usar dentro de la clase
    private $numeroCuenta;
    private $nombreTitular;

    // Saldo es público para poder actualizarse dentro de los métodos
    public $saldo;

    /*
        Método constructor:
        Se ejecuta automáticamente al crear un objeto.
        Inicializa los valores de número de cuenta, nombre del titular y saldo.
    */
   public function __construct($numeroCuenta, $nombreTitular, $saldo = 0)
{
    $this->numeroCuenta = (int) $numeroCuenta;     // Convertimos a entero
    $this->nombreTitular = (string) $nombreTitular; // Convertimos a cadena
    $this->saldo = (float) $saldo;                 // Convertimos a decimal
}


    // Método para realizar depósitos
    public function depositar($monto)
    {
        // Suma el monto ingresado al saldo actual
        $this->saldo += $monto;
    }

    // Método para realizar retiros
    public function retirar($monto)
    {
        // Verifica si hay suficiente dinero para retirar
        if($monto <= $this->saldo){
            $this->saldo -= $monto; // Resta el monto del saldo
        } else {
            // Si no hay suficiente, muestra un mensaje
            return "Fondos insuficientes.";
        }
    }

    // Método que devuelve los datos de la cuenta en formato de texto HTML
    public function mostrarDatos()
    {
        return "
        <b>Número de Cuenta:</b> {$this->numeroCuenta} <br>
        <b>Titular:</b> {$this->nombreTitular} <br>
        <b>Saldo Actual:</b> \$ {$this->saldo}
        ";
    }
}
