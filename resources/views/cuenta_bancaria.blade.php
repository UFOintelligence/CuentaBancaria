<!DOCTYPE html>
<html>
<head>
    <title>Actividad 1 - Cuenta Bancaria</title>

    <!-- Estilos para darle presentación a la página -->
    <style>
        /* Estilo general del cuerpo de la página */
        body {
            font-family: Arial, sans-serif;
            background-color: #f1f5f9; /* Fondo gris claro */
            padding: 40px;
            text-align: center;
        }

        /* Color del título */
        h2 {
            color: #0A4C86; /* Azul corporativo */
        }

        /* Caja que contiene el formulario */
        .form-box {
            background: white;
            padding: 25px;
            width: 400px;
            margin: auto;
            border-radius: 10px; /* Bordes redondeados */
            box-shadow: 0 4px 10px rgba(0,0,0,0.15); /* Sombra suave */
            text-align: left;
        }

        /* Etiquetas de los campos */
        label {
            font-weight: bold;
        }

        /* Campos de entrada de datos */
        input {
            width: 100%;
            padding: 8px;
            margin-top: 4px;
            border-radius: 6px;
            border: 1px solid #bfc9d6;
        }

        /* Botón principal */
        .btn {
            background-color: #0A4C86;
            color: white;
            border: none;
            padding: 10px;
            width: 100%;
            margin-top: 15px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        /* Efecto hover del botón */
        .btn:hover {
            background-color: #073a67;
        }

        /* Botón para regresar al inicio */
        .back-btn {
            display: inline-block;
            margin-top: 25px;
            background-color: #6b7280;
            padding: 8px 18px;
            border-radius: 6px;
            color: white;
            text-decoration: none;
        }

        .back-btn:hover {
            background-color: #4b5563;
        }

        /* Caja donde se muestra el resultado final */
        .resultado-box {
            margin-top: 25px;
            background: white;
            padding: 15px;
            width: 400px;
            margin-left: auto;
            margin-right: auto;
            border-radius: 8px;
            font-size: 18px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.10);
        }
    </style>
</head>
<body>

<!-- Título principal -->
<h2>Actividad 1 - Cuenta Bancaria</h2>

<!-- Sección del formulario -->
<div class="form-box">
    <!-- Formulario que envía los datos al método POST en la ruta /cuenta_bancaria -->
    <form method="POST" action="/cuenta_bancaria">
        @csrf <!-- Token obligatorio de Laravel para seguridad -->

        <!-- Número de cuenta bancario -->
        <label>Número de Cuenta:</label>
        <input type="number" name="numeroCuenta" required><br><br>

        <!-- Nombre del titular de la cuenta -->
        <label>Nombre del Titular:</label>
        <input type="text" name="nombreTitular" required><br><br>

        <!-- Saldo inicial de la cuenta -->
        <label>Saldo Inicial:</label>
        <input type="number" step="0.01" name="saldoInicial" required><br><br>

        <!-- Monto a depositar -->
        <label>Monto a Depositar:</label>
        <input type="number" step="0.01" name="deposito"><br><br>

        <!-- Monto a retirar -->
        <label>Monto a Retirar:</label>
        <input type="number" step="0.01" name="retiro"><br><br>

        <!-- Botón para ejecutar las operaciones -->
        <button type="submit" class="btn">Aplicar Operaciones</button>
    </form>
</div>

<!-- Si existe un resultado, se muestra -->
@if(isset($resultado))
<div class="resultado-box">
    <h3>Resultado Final de la Cuenta:</h3>
    {!! $resultado !!} <!-- Se imprime HTML sin escapar -->
</div>
@endif

<!-- Botón para volver a la página principal -->
<a href="/" class="back-btn">← Volver al Inicio</a>

</body>
</html>
