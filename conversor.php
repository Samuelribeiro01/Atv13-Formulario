<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Conversor de Temperatura</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; padding: 50px; background-color: #f0f8ff; }
        main { max-width: 350px; margin: auto; background: white; padding: 25px; border-radius: 15px; border: 2px solid #007bff; }
        h2 { color: #007bff; text-align: center; }
        label { display: block; margin-bottom: 8px; font-weight: bold; }
        input[type="number"] { width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background-color: #007bff; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; }
        button:hover { background-color: #0056b3; }
        output { display: block; margin-top: 25px; padding: 15px; background: #e7f3ff; border-radius: 8px; text-align: center; font-size: 1.2em; color: #333; }
    </style>
</head>
<body>

<main>
    <h2>Termômetro PHP</h2>
    
    <form method="POST">
        <label for="celsius">Temperatura em Celsius (°C):</label>
        <input type="number" name="celsius" id="celsius" step="0.1" required placeholder="Ex: 25.5">
        
        <button type="submit">Converter para Fahrenheit</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $celsius = filter_input(INPUT_POST, 'celsius', FILTER_VALIDATE_FLOAT);

        if ($celsius !== false) {
            $fahrenheit = ($celsius * 1.8) + 32;

            echo "<output>";
            echo "<strong>$celsius °C</strong> equivalem a<br>";
            echo "<strong>" . number_format($fahrenheit, 2, ',', '.') . " °F</strong>";
            echo "</output>";
        } else {
            echo "<p style='color:red; text-align:center;'>Entrada inválida.</p>";
        }
    }
    ?>
</main>

</body>
</html>