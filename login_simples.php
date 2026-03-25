<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Área Restrita</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #e9ecef; display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        main { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 320px; }
        header { text-align: center; margin-bottom: 20px; }
        h2 { color: #333; margin: 0; }
        label { display: block; margin-top: 15px; font-weight: 600; color: #555; }
        input { width: 100%; padding: 12px; margin-top: 5px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; margin-top: 25px; background-color: #2b3d4f; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; font-weight: bold; }
        button:hover { background-color: #1a252f; }
        p { margin-top: 20px; padding: 10px; border-radius: 6px; text-align: center; font-size: 14px; }
        .sucesso { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .erro { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c2c7; }
    </style>
</head>
<body>

<main>
    <header>
        <h2>Acesso ao Painel</h2>
    </header>

    <form method="POST">
        <label for="usuario">Usuário:</label>
        <input type="text" name="usuario" id="usuario" required>

        <label for="senha">Senha:</label>
        <input type="password" name="senha" id="senha" required>

        <button type="submit">Entrar</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $usuarioCorreto = "admin";
        $senhaCorreta = "12345";

        $usuarioEnviado = $_POST['usuario'];
        $senhaEnviada = $_POST['senha'];

        if ($usuarioEnviado === $usuarioCorreto && $senhaEnviada === $senhaCorreta) {
            echo "<p class='sucesso'><strong>Bem-vindo!</strong><br>Acesso concedido com sucesso.</p>";
        } else {
            echo "<p class='erro'><strong>Erro de Autenticação!</strong><br>Usuário ou senha inválidos.</p>";
        }
    }
    ?>
</main>

<footer>
    <p style="color: #888; font-size: 12px;">© 2026 Sistema de Segurança</p>
</footer>

</body>
</html>