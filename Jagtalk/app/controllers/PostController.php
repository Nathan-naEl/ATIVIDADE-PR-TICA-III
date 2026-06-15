<?php
// app/controllers/PostController.php
require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../models/Curtida.php';
require_once __DIR__ . '/../models/Usuario.php';

class PostController {
    public function feed() {
        if (!isset($_SESSION['usuario_id'])) { header('Location: /Jagtalk/'); exit; }

        $postModel = new Post();
        $curtidaModel = new Curtida();
        $usuarioModel = new Usuario();

        // Tratamento de requisições POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Caso seja curtida síncrona/assíncrona via AJAX
            if (isset($_POST['action']) && $_POST['action'] === 'like') {
                $post_id = intval($_POST['post_id']);
                $curtiu = $curtidaModel->alternarCurtida($_SESSION['usuario_id'], $post_id);
                $total = $curtidaModel->contarCurtidas($post_id);
                
                echo json_encode(['sucesso' => true, 'curtiu' => $curtiu, 'total_curtidas' => $total]);
                exit;
            }

            // Inserção de Novo Post
            $conteudo = trim($_POST['conteudo'] ?? '');
            if (!empty($conteudo)) {
                $postModel->criar($_SESSION['usuario_id'], $conteudo);
            }
            header('Location: /Jagtalk/feed');
            exit;
        }

        $usuarioLogado = $usuarioModel->buscarPorId($_SESSION['usuario_id']);
        $postsRaw = $postModel->listarFeed($_SESSION['usuario_id']);
        
        $posts = [];
        foreach ($postsRaw as $p) {
            $p['total_curtidas'] = $curtidaModel->contarCurtidas($p['id']);
            $p['curtiu'] = $curtidaModel->usuarioCurtiu($_SESSION['usuario_id'], $p['id']);
            $posts[] = $p;
        }

        require __DIR__ . '/../views/feed/feed.php';
    }
}