<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Contador de Caracteres</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; padding: 40px; background-color: #fdfdfd; }
        main { max-width: 500px; margin: auto; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border: 1px solid #eee; }
        h2 { color: #333; margin-top: 0; }
        label { display: block; margin-bottom: 10px; font-weight: bold; color: #666; }
        textarea { width: 100%; height: 150px; padding: 12px; border: 1px solid #ccc; border-radius: 8px; box-sizing: border-box; resize: vertical; font-size: 16px; }
        button { width: 100%; padding: 12px; margin-top: 15px; background-color: #008080; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: bold; }
        button:hover { background-color: #006666; }
        aside { margin-top: 25px; padding: 15px; background-color: #e6fffa; border-left: 4px solid #008080; color: #004d4d; }
    </style>
</head>
<body>

<main>
    <h2>Contador de Texto</h2>
    
    <form method="POST">
        <label for="mensagem">Digite ou cole seu texto aqui:</label>
        <textarea name="mensagem" id="mensagem" required placeholder="Escreva algo..."></textarea>
        
        <button type="submit">Contar Caracteres</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $texto = $_POST['mensagem'];

        $quantidade = mb_strlen($texto, 'UTF-8');

        $textoSemEspacos = str_replace(' ', '', $texto);
        $quantidadeSemEspacos = mb_strlen($textoSemEspacos, 'UTF-8');

        echo "<aside>";
            echo "<strong>Análise do Texto:</strong><br>";
            echo "Total de caracteres: <strong>$quantidade</strong> (incluindo espaços).<br>";
            echo "Total sem espaços: <strong>$quantidadeSemEspacos</strong>.";
        echo "</aside>";
    }
    ?>
</main>

</body>
</html>