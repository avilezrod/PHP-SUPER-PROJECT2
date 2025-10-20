<?php
session_start();

if (isset($_POST['tema'])) {
    $_SESSION['tema'] = $_POST['tema'];
}
$tema = $_SESSION['tema'] ?? 'claro';

if (!isset($_SESSION['usuario'])) {
    echo "Faça login <a href='index.php'>aqui</a>";
    exit;
}

$produtos = ['camisa', 'calça', 'sapato', 'boné', 'meia'];
$filtro = $_GET['busca'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Produtos</title>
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
    <p>Olá, <?php echo htmlspecialchars($_SESSION['usuario']); ?>!</p>

    <form method="post" action="">
        <select name="tema" onchange="this.form.submit()">
            <option value="claro" <?php if ($tema === 'claro') echo 'selected'; ?>>Claro</option>
            <option value="escuro" <?php if ($tema === 'escuro') echo 'selected'; ?>>Escuro</option>
        </select>
    </form>

    <form method="get" action="">
        Buscar produto:
        <input type="text" name="busca" value="<?php echo htmlspecialchars($filtro); ?>">
        <input type="submit" value="Buscar">
    </form>

    <ul>
        <?php
        foreach ($produtos as $p) {
            if ($filtro === '' || str_contains(strtolower($p), strtolower($filtro))) {
                echo "<li>" . htmlspecialchars($p) . "</li>";
            }
        }
        ?>
    </ul>

    <p><a href="index.php">Sair</a></p>
</body>
</html>
