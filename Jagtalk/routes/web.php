<?php
// routes/web.php
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/PostController.php';
require_once __DIR__ . '/../app/controllers/PerfilController.php';
require_once __DIR__ . '/../app/controllers/BuscaController.php';

function rotear($url) {
    // Tratando a subpasta da aplicação (ex: /Jagtalk/feed -> /feed)
    $path = str_replace('/Jagtalk', '', $url);
    $path = parse_url($path, PHP_URL_PATH);

    switch ($path) {
        case '/':
        case '':
            (new AuthController())->login();
            break;
        case '/cadastro':
            (new AuthController())->cadastro();
            break;
        case '/feed':
            (new PostController())->feed();
            break;
        case '/perfil':
            (new PerfilController())->meuPerfil();
            break;
        case '/usuarios':
            (new BuscaController())->buscar();
            break;
        case '/usuario':
            (new PerfilController())->perfilAlheio();
            break;
        case '/logout':
            (new AuthController())->logout();
            break;
        default:
            http_response_code(404);
            echo "<h1>Página não encontrada (404)</h1>";
            break;
    }
}