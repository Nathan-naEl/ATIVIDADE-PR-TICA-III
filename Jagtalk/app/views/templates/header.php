<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title><?=$titulo ?? 'Jagtalk'?></title>
    <link rel="stylesheet" href="/Jagtalk/public/css/style.css">
    <script src="/Jagtalk/public/js/script.js" defer></script>
</head>
<body>
<nav class="navbar">
    <span class="brand">🐆 Jagtalk</span>
    <div>
        <?php if(isset($_SESSION['usuario_id'])): ?>
            <a href="/Jagtalk/feed">Feed</a>
            <a href="/Jagtalk/usuarios">Buscar</a>
            <a href="/Jagtalk/perfil">Meu Perfil</a>
            <a href="/Jagtalk/logout" style="color:#fca5a5;">Sair</a>
        <?php else: ?>
            <a href="/Jagtalk/">Login</a>
            <a href="/Jagtalk/cadastro">Cadastrar</a>
        <?php endif; ?>
    </div>
</nav>