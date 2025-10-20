<?php
session_start();

if (isset($_POST['tema'])) {
    $_SESSION['tema'] = $_POST['tema'];
}
$tema = $_SESSION['tema'] ?? 'claro';

$usuarioCorreto = 'usuario';
$senhaCorreta = '12345';

$usuario = $_POST['usuario'] ?? '';
$senha = $_POST['senha'] ?? '';

if ($usuario === $usuarioCorreto && $senha === $senhaCorreta) {
    $_SESSION['usuario'] = $usuario;
    header('Location: produtos.php');
    exit;
} else {
    ?>
    <!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <title>Login</title>
        <?php
        if ($tema === 'escuro') {
            echo '<style>
                body { background: #121212; color: #eee; }
                a { color: #66aaff; }
            </style>';
        } else {
            echo '<style>
                body { background: #fafafa; color: #222; }
                a { color: #0055cc; }
            </style>';
        }
        ?>
    </head>
    <body>
        <p>Usuário ou senha incorretos. <a href="index.php">Tentar novamente</a></p>
    </body>
    </html>
    <?php
    exit;
}
?>
