<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Verificador de Par ou Ímpar</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 30px; }
        main { max-width: 400px; margin: auto; border: 2px solid #eee; padding: 20px; border-radius: 8px; }
        label { font-weight: bold; }
        input[type="number"] { width: 100%; padding: 8px; margin: 10px 0; box-sizing: border-box; }
        button { background-color: #28a745; color: white; border: none; padding: 10px 20px; width: 100%; cursor: pointer; }
        button:hover { background-color: #218838; }
        p { margin-top: 20px; padding: 10px; border-radius: 4px; text-align: center; }
        .par { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .impar { background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
    </style>
</head>
<body>

    <main>
        <h3>Verificar Par ou Ímpar</h3>
        
        <form method="POST">
            <label for="numero">Digite um número inteiro:</label>
            <input type="number" name="numero" id="numero" required>
            <button type="submit">Verificar</button>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $numero = filter_input(INPUT_POST, 'numero', FILTER_VALIDATE_INT);

            if ($numero !== false && $numero !== null) {
                // Lógica principal: se o resto da divisão por 2 for 0, é par
                if ($numero % 2 == 0) {
                    echo "<p class='par'>O número <strong>$numero</strong> é <strong>PAR</strong>.</p>";
                } else {
                    echo "<p class='impar'>O número <strong>$numero</strong> é <strong>ÍMPAR</strong>.</p>";
                }
            } else {
                echo "<p style='color:red;'>Por favor, insira um número inteiro válido.</p>";
            }
        }
        ?>
    </main>

</body>
</html>