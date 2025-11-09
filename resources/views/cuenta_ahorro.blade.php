<!DOCTYPE html>
<html>
<head>
    <title>Actividad 2 - Cuenta de Ahorro</title>

    <!-- Estilos visuales para una mejor presentación -->
    <style>
        /* Estilo general de la página */
        body {
            font-family: Arial, sans-serif;
            background-color: #f1f5f9; /* Fondo suave */
            padding: 40px;
            text-align: center;
        }

        /* Título principal */
        h2 {
            color: #0A4C86; /* Azul para mantener uniformidad */
        }

        /* Contenedor del formulario */
        .form-box {
            background: white;
            padding: 25px;
            width: 400px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15); /* Sombra suave */
            text-align: left;
        }

        /* Estilo de etiquetas */
        label {
            font-weight: bold;
        }

        /* Campos de entrada */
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

        /* Caja donde se mostrará el resultado */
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

<!-- Título principal de la actividad -->
<h2>Actividad 2 - Cuenta de Ahorro</h2>

<!-- Contenedor del formulario -->
<div class="form-box">

    <!-- Formulario que envía los datos a la ruta POST /cuenta_ahorro -->
    <form method="POST" action="/cuenta_ahorro">
        @csrf <!-- Token obligatorio de Laravel -->

        <!-- Número de cuenta -->
        <label>Número de Cuenta:</label>
        <input type="number" name="numeroCuenta" required><br><br>

        <!-- Nombre del titular -->
        <label>Nombre del Titular:</label>
        <input type="text" name="nombreTitular" required><br><br>

        <!-- Saldo inicial -->
        <label>Saldo Inicial:</label>
        <input type="number" step="0.01" name="saldoInicial" required><br><br>

        <!-- Tasa de interés (%) que se aplicará -->
        <label>Tasa de Interés (%):</label>
        <input type="number" step="0.01" name="tasaInteres" required><br><br>

        <!-- Botón para ejecutar el cálculo -->
        <button type="submit" class="btn">Aplicar Interés</button>
    </form>
</div>

<!-- Si existe un resultado, significa que ya se procesó la operación -->
@if(isset($resultado))
<div class="resultado-box">
    <h3>Resultado de la Cuenta:</h3>
    {!! $resultado !!} <!-- Se imprime la información de la cuenta -->
</div>
@endif

<!-- Botón para volver al menú principal -->
<a href="/" class="back-btn">← Volver al Inicio</a>

</body>
</html>
