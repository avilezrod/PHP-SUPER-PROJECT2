<?php
session_start();

if (isset($_POST['tema'])) {
    $_SESSION['tema'] = $_POST['tema'];
}
$tema = $_SESSION['tema'] ?? 'claro';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Página Inicial</title>
    <?php
    if ($tema === 'escuro') {
        echo '<style>
            body { background: #121212; color: #eee; }
            input, select { background: #222; color: #eee; }
            a { color: #66aaff; }
        </style>';
    } else {
        echo '<style>
            body { background: #fafafa; color: #222; }
            input, select { background: #fff; color: #222; }
            a { color: #0055cc; }
        </style>';
    }
    ?>
</head>
<body>
    <h2>Login simples</h2>

    <form method="post" action="">
        <select name="tema" onchange="this.form.submit()">
            <option value="claro" <?php if ($tema === 'claro') echo 'selected'; ?>>Claro</option>
            <option value="escuro" <?php if ($tema === 'escuro') echo 'selected'; ?>>Escuro</option>
        </select>
    </form>

    <form action="login.php" method="post">
        <label for="usuario">Usuário:</label>
        <input type="text" id="usuario" name="usuario" required>
        <br>
        <label for="senha">Senha:</label>
        <input type="password" id="senha" name="senha" required>
        <br>
        <input type="submit" value="Entrar">
    </form>
</body>
</html>
