<?php
$resultado = '';
$error = '';
$numero1 = '';
$numero2 = '';
$operacion = 'suma';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $numero1 = trim($_POST['numero1'] ?? '');
    $numero2 = trim($_POST['numero2'] ?? '');
    $operacion = $_POST['operacion'] ?? '';

    if (!is_numeric($numero1) || !is_numeric($numero2)) {

        $error = 'Ingresa dos números válidos.';

    } else {

        $n1 = (float)$numero1;
        $n2 = (float)$numero2;

        switch ($operacion) {

            case 'suma':
                $resultado = $n1 + $n2;
                break;

            case 'resta':
                $resultado = $n1 - $n2;
                break;

            case 'multiplicacion':
                $resultado = $n1 * $n2;
                break;

            case 'division':
                if ($n2 == 0) {
                    $error = 'No se puede dividir entre cero.';
                } else {
                    $resultado = $n1 / $n2;
                }
                break;

            default:
                $error = 'Selecciona una operación válida.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora PHP</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4f8;
            margin: 0;
            padding: 24px;
            color: #233047;
        }

        main {
            max-width: 420px;
            margin: 60px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 18px #0002;
        }

        h1 {
            font-size: 24px;
            text-align: center;
            color: #2563eb;
        }

        label {
            display: block;
            margin: 20px 0 8px;
        }

        input, select, button {
            box-sizing: border-box;
            width: 100%;
            padding: 12px;
            font-size: 16px;
            border-radius: 6px;
        }

        input, select {
            border: 1px solid #aab6c5;
        }

        button {
            margin-top: 20px;
            border: 0;
            background: #2563eb;
            color: white;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .resultado, .error {
            margin-top: 20px;
            padding: 15px;
            border-radius: 6px;
            text-align: center;
        }

        .resultado {
            background: #e6f7eb;
            color: #166534;
            font-weight: bold;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>

<body>

<main>

    <h1>Calculadora PHP</h1>

    <form method="post">

        <label for="numero1">Ingresa el primer número</label>

        <input
            type="number"
            id="numero1"
            name="numero1"
            step="any"
            required
            value="<?= htmlspecialchars($numero1, ENT_QUOTES, 'UTF-8') ?>"
        >

        <label for="numero2">Ingresa el segundo número</label>

        <input
            type="number"
            id="numero2"
            name="numero2"
            step="any"
            required
            value="<?= htmlspecialchars($numero2, ENT_QUOTES, 'UTF-8') ?>"
        >

        <label for="operacion">Selecciona una operación</label>

        <select id="operacion" name="operacion">

            <option value="suma" <?= $operacion === 'suma' ? 'selected' : '' ?>>
                Suma (+)
            </option>

            <option value="resta" <?= $operacion === 'resta' ? 'selected' : '' ?>>
                Resta (-)
            </option>

            <option value="multiplicacion" <?= $operacion === 'multiplicacion' ? 'selected' : '' ?>>
                Multiplicación (*)
            </option>

            <option value="division" <?= $operacion === 'division' ? 'selected' : '' ?>>
                División (/)
            </option>

        </select>

        <button type="submit">Calcular</button>

    </form>

    <?php if ($error !== ''): ?>

        <p class="error">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>

    <?php elseif ($resultado !== ''): ?>

        <p class="resultado">
            Resultado: <?= htmlspecialchars((string)$resultado, ENT_QUOTES, 'UTF-8') ?>
        </p>

    <?php endif; ?>

</main>

</body>
</html>