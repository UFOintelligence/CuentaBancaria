<!DOCTYPE html>
<html>
<head>
    <title>Unidad I - Programación Orientada a Objetos</title>

    <!-- Estilos CSS para mejorar la presentación visual -->
    <style>
        /* Estilo general de la página */
        body {
            font-family: Arial, sans-serif;
            margin: 50px;
            text-align: center;
        }

        /* Estilo del título principal */
        h1 {
            color: #1368C4; /* Azul principal */
        }

        /* Estilo de los botones */
        .btn {
            background-color: #1368C4; /* Fondo azul */
            color: white; /* Texto blanco */
            border: none;
            padding: 12px 25px;
            font-size: 16px;
            cursor: pointer;
            border-radius: 6px;
            margin-top: 10px;
            width: 280px; /* Tamaño uniforme */
        }

        /* Efecto hover para mejor interacción */
        .btn:hover {
            background-color: #0e4e96;
        }

        /* Separación vertical entre botones */
        .container {
            margin-top: 40px;
        }
    </style>
</head>
<body>

<!-- Título principal de la unidad -->
<h1>Unidad I - Programación Orientada a Objetos</h1>

<!-- Breve instrucción para el usuario -->
<p>Seleccione una actividad para realizar:</p>

<div class="container">

    <!-- -------------------------------------------------------
         BOTÓN: Ir a Actividad 1 (Cuenta Bancaria)
         -------------------------------------------------------
         Este botón redirige al usuario al formulario donde se
         trabajará la Actividad 1 (depósito y retiro en una cuenta).
    -->
    <form action="{{ route('cuenta_bancaria.form') }}" method="GET">
        <button class="btn" type="submit">
            Realizar Actividad 1 (Cuenta Bancaria)
        </button>
    </form>

    <br>

    <!-- -------------------------------------------------------
         BOTÓN: Ir a Actividad 2 (Cuenta de Ahorro)
         -------------------------------------------------------
         Este botón redirige al formulario donde se demostrará
         el uso de herencia aplicando interés a la cuenta.
    -->
    <form action="{{ route('cuenta_ahorro.form') }}" method="GET">
        <button class="btn" type="submit">
            Realizar Actividad 2 (Cuenta Ahorro)
        </button>
    </form>

</div>

</body>
</html>
