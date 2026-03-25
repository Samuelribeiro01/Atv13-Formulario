<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calculadora PHP</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; padding: 40px; background-color: #f4f4f9; }
        main { max-width: 350px; margin: auto; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; }
        label { display: block; margin: 10px 0 5px; font-weight: bold; }
        input, select { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background-color: #4A90E2; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #357ABD; }
        .resultado-box { margin-top: 20px; padding: 15px; border-left: 5px solid #4A90E2; background: #eef6ff; }
    </style>
</head>
<body>

<main>
    <h2>Minha Calculadora</h2>
    
    <form method="POST">
        <label for="n1">Número 1:</label>
        <input type="number" name="n1" id="n1" step="any" required>

        <label for="operacao">Operação:</label>
        <select name="operacao" id="operacao">
            <option value="soma">Soma (+)</option>
            <option value="subtracao">Subtração (-)</option>
            <option value="multiplicacao">Multiplicação (*)</option>
            <option value="divisao">Divisão (/)</option>
        </select>

        <label for="n2">Número 2:</label>
        <input type="number" name="n2" id="n2" step="any" required>

        <button type="submit">Calcular</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $n1 = filter_input(INPUT_POST, 'n1', FILTER_VALIDATE_FLOAT);
        $n2 = filter_input(INPUT_POST, 'n2', FILTER_VALIDATE_FLOAT);
        $op = $_POST['operacao'];
        $resultado = "";
        $erro = "";

        if ($n1 !== false && $n2 !== false) {
            switch ($op) {
                case 'soma':
                    $resultado = $n1 + $n2;
                    $simbolo = "+";
                    break;
                case 'subtracao':
                    $resultado = $n1 - $n2;
                    $simbolo = "-";
                    break;
                case 'multiplicacao':
                    $resultado = $n1 * $n2;
                    $simbolo = "*";
                    break;
                case 'divisao':
                    if ($n2 != 0) {
                        $resultado = $n1 / $n2;
                        $simbolo = "/";
                    } else {
                        $erro = "Erro: Divisão por zero não permitida!";
                    }
                    break;
                default:
                    $erro = "Operação inválida.";
            }

            if ($erro) {
                echo "<p style='color:red; margin-top:20px;'>$erro</p>";
            } else {
                echo "<section class='resultado-box'>";
                echo "<strong>Resultado:</strong><br>";
                echo "$n1 $simbolo $n2 = <strong>$resultado</strong>";
                echo "</section>";
            }
        }
    }
    ?>
</main>

</body>
</html>