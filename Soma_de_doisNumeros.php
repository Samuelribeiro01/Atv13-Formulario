<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Soma Simples</title>
    <style>
        body { font-family: sans-serif; padding: 20px; line-height: 1.6; }
        form { border: 1px solid #ccc; padding: 15px; max-width: 300px; }
        label, input { display: block; margin-bottom: 10px; }
        button { cursor: pointer; background: #007bff; color: white; border: none; padding: 8px 12px; }
        .resultado { margin-top: 15px; font-weight: bold; color: green; }
    </style>
</head>
<body>

    <main>
        <h2>Calculadora de Soma</h2>
        
        <form method="POST">
            <label for="num1">Primeiro Número:</label>
            <input type="number" name="num1" id="num1" required step="any">

            <label for="num2">Segundo Número:</label>
            <input type="number" name="num2" id="num2" required step="any">

            <button type="submit">Somar</button>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $n1 = filter_input(INPUT_POST, 'num1', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            $n2 = filter_input(INPUT_POST, 'num2', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            
            if ($n1 !== false && $n2 !== false) {
                $soma = $n1 + $n2;
                echo "<p class='resultado'>O resultado da soma é: $soma</p>";
            } else {
                echo "<p style='color:red;'>Por favor, insira números válidos.</p>";
            }
        }
        ?>
    </main>

</body>
</html>