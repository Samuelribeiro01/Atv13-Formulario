<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerador de Tabuada</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; padding: 40px; background-color: #f8f9fa; }
        main { max-width: 300px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; }
        label { display: block; margin-bottom: 8px; font-weight: bold; }
        input { width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background-color: #6f42c1; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #59359a; }
        table { width: 100%; margin-top: 20px; border-collapse: collapse; }
        td { padding: 10px; border-bottom: 1px solid #eee; text-align: center; }
        tr:last-child td { border-bottom: none; }
        tr:nth-child(even) { background-color: #fdfdfd; }
    </style>
</head>
<body>

<main>
    <h2>Tabuada Automática</h2>
    
    <form method="GET">
        <label for="numero">Qual tabuada deseja?</label>
        <input type="number" name="numero" id="numero" required placeholder="Ex: 7">
        <button type="submit">Gerar Tabuada</button>
    </form>

    <?php
    if (isset($_GET['numero']) && $_GET['numero'] !== "") {
        $num = filter_input(INPUT_GET, 'numero', FILTER_VALIDATE_INT);

        if ($num !== false) {
            echo "<table>";
            echo "<caption><strong>Tabuada do $num</strong></caption>";
            
            // Laço de repetição de 1 a 10
            for ($i = 1; $i <= 10; $i++) {
                $resultado = $num * $i;
                echo "<tr>";
                echo "<td>$num x $i =</td>";
                echo "<td><strong>$resultado</strong></td>";
                echo "</tr>";
            }
            
            echo "</table>";
        } else {
            echo "<p style='color:red; text-align:center; margin-top:15px;'>Insira um número inteiro válido.</p>";
        }
    }
    ?>
</main>

</body>
</html>