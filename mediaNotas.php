<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calculadora de Média</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f0f2f5; padding: 40px; }
        main { max-width: 400px; margin: auto; background: #fff; padding: 25px; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; margin-top: 20px; background-color: #4A90E2; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #357ABD; }
        aside { margin-top: 25px; padding: 15px; border-radius: 8px; text-align: center; }
        .aprovado { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .reprovado { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c2c7; }
    </style>
</head>
<body>

<main>
    <h2>Média Escolar</h2>
    
    <form method="POST">
        <label for="n1">Nota 1:</label>
        <input type="number" name="n1" id="n1" step="0.1" min="0" max="10" required>

        <label for="n2">Nota 2:</label>
        <input type="number" name="n2" id="n2" step="0.1" min="0" max="10" required>

        <label for="n3">Nota 3:</label>
        <input type="number" name="n3" id="n3" step="0.1" min="0" max="10" required>

        <button type="submit">Calcular Média</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $n1 = filter_input(INPUT_POST, 'n1', FILTER_VALIDATE_FLOAT);
        $n2 = filter_input(INPUT_POST, 'n2', FILTER_VALIDATE_FLOAT);
        $n3 = filter_input(INPUT_POST, 'n3', FILTER_VALIDATE_FLOAT);

        if ($n1 !== false && $n2 !== false && $n3 !== false) {
            $media = ($n1 + $n2 + $n3) / 3;
            $mediaFormatada = number_format($media, 1, ',', '.');

            if ($media >= 7) {
                $classe = "aprovado";
                $mensagem = "Parabéns! Você foi APROVADO.";
            } else {
                $classe = "reprovado";
                $mensagem = "Infelizmente você foi REPROVADO.";
            }

            echo "<aside class='$classe'>";
                echo "Sua média final foi: <strong>$mediaFormatada</strong><br>";
                echo "Status: <strong>$mensagem</strong>";
            echo "</aside>";
        }
    }
    ?>
</main>

</body>
</html>