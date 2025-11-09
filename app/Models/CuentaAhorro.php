<?php

namespace App\Models;
use App\Models\CuentaBancaria;

// ---------------------------------------------------------
// Clase CuentaAhorro
// ---------------------------------------------------------
// Esta clase hereda de CuentaBancaria, lo que significa que
// tiene todos los atributos y métodos de la clase padre.
// Además, agrega un comportamiento adicional: la tasa de interés.
//
class CuentaAhorro extends CuentaBancaria
{
    // Atributo privado para almacenar el porcentaje de interés
    private $tasaInteres;

    /*
        Constructor de la clase CuentaAhorro.
        Recibe los parámetros necesarios para inicializar la cuenta.
        Utiliza "parent::__construct" para llamar al constructor
        de la clase CuentaBancaria.
    */
    public function __construct($numeroCuenta, $nombreTitular, $saldo, $tasaInteres)
    {
        // Llama al constructor de la clase padre (CuentaBancaria)
        parent::__construct($numeroCuenta, $nombreTitular, $saldo);

        // Convertimos la tasa de interés a decimal (float)
        $this->tasaInteres = (float) $tasaInteres;
    }

    /*
        Método aplicarInteres():
        Calcula el interés según la tasa establecida y lo deposita
        directamente en el saldo de la cuenta usando el método depositar().
    */
    public function aplicarInteres()
    {
        // Fórmula: interés = (tasaInteres ÷ 100) × saldo
        $interes = ($this->tasaInteres / 100) * $this->saldo;

        // El interés calculado se suma al saldo mediante el método depositar()
        $this->depositar($interes);
    }
}
