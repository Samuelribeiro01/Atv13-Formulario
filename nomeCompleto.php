<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Formatador de Nome</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; padding: 40px; background-color: #f0f2f5; }
        main { max-width: 450px; margin: auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        fieldset { border: 1px solid #ddd; border-radius: 8px; padding: 15px; }
        legend { padding: 0 10px; font-weight: bold; color: #333; }
        label { display: block; margin-top: 10px; }
        input[type="text"] { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { margin-top: 20px; width: 100%; padding: 12px; background-color: #5856d6; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #4543a3; }
        section { margin-top: 25px; padding: 15px; border: 1px dashed #5856d6; background-color: #f9f9ff; text-align: center; }
        h2 { color: #5856d6; margin: 0; }
    </style>
</head>
<body>

<main>
    <form method="POST">
        <fieldset>
            <legend>Identificação Pessoal</legend>
            
            <label for="nome">Nome:</label>
            <input type="text" name="nome" id="nome" required placeholder="Ex: joão">

            <label for="sobrenome">Sobrenome:</label>
            <input type="text" name="sobrenome" id="sobrenome" required placeholder="Ex: SILVA">

            <button type="submit">Gerar Nome Completo</button>
        </fieldset>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = trim($_POST['nome']);
        $sobrenome = trim($_POST['sobrenome']);

        if (!empty($nome) && !empty($sobrenome)) {
            $nomeCompleto = $nome . " " . $sobrenome;
            
            $nomeFormatado = mb_convert_case($nomeCompleto, MB_CASE_TITLE, "UTF-8");

            echo "<section>";
                echo "<span>Seu nome completo formatado é:</span>";
                echo "<h2>$nomeFormatado</h2>";
            echo "</section>";
        }
    }
    ?>

</main>

</body>
</html>