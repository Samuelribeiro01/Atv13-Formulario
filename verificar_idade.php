<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Verificador de Maioridade</title>
    <style>
        body { font-family: 'Verdana', sans-serif; background-color: #f4f7f6; padding: 40px; }
        article { max-width: 400px; margin: auto; background: #fff; padding: 30px; border-radius: 10px; border-top: 5px solid #ff5722; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        h2 { color: #333; text-align: center; }
        label { display: block; margin-bottom: 10px; font-weight: bold; }
        input { width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background-color: #ff5722; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; transition: 0.3s; }
        button:hover { background-color: #e64a19; }
        p { margin-top: 25px; padding: 15px; border-radius: 5px; text-align: center; font-weight: bold; }
        .maior { background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; }
        .menor { background-color: #f8d7da; color: #842029; border: 1px solid #f5c2c7; }
    </style>
</head>
<body>

<article>
    <h2>Verificador de Idade</h2>
    
    <form method="POST">
        <label for="idade">Informe sua idade:</label>
        <input type="number" name="idade" id="idade" min="0" max="150" required placeholder="Ex: 21">
        
        <button type="submit">Verificar Status</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
       $idade = filter_input(INPUT_POST, 'idade', FILTER_VALIDATE_INT);

        if ($idade !== false && $idade !== null) {
            if ($idade >= 18) {
                echo "<p class='maior'>Você tem $idade anos. <br>✅ É MAIOR de idade.</p>";
            } else {
                echo "<p class='menor'>Você tem $idade anos. <br>🚫 É MENOR de idade.</p>";
            }
        } else {
            echo "<p style='color:red;'>Por favor, digite uma idade válida.</p>";
        }
    }
    ?>
</article>

</body>
</html>