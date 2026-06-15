<?php
// app/controllers/PerfilController.php
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../models/Seguidor.php';
require_once __DIR__ . '/../models/Curtida.php';

class PerfilController {
    public function meuPerfil() {
        if (!isset($_SESSION['usuario_id'])) { header('Location: /Jagtalk/'); exit; }

        $usuarioModel = new Usuario();
        $postModel = new Post();
        $seguidorModel = new Seguidor();
        
        $erro = ''; $sucesso = '';
        $idLogado = $_SESSION['usuario_id'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Alteração de Foto
            if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                    $novoNome = time() . "_" . $idLogado . "." . $ext;
                    if (move_uploaded_file($_FILES['foto']['tmp_tmp_name'] ?? $_FILES['foto']['tmp_name'], __DIR__ . '/../../public/uploads/' . $novoNome)) {
                        $usuarioModel->atualizarFoto($idLogado, $novoNome);
                        $sucesso = "Foto de perfil atualizada!";
                    }
                } else { $erro = "Formato de foto inválido. Use JPG, JPEG ou PNG."; }
            }
            // Alteração de Senha
            elseif (isset($_POST['senha_atual'])) {
                $atual = $_POST['senha_atual'];
                $nova = $_POST['nova_senha'];
                $conf = $_POST['confirmar_nova_senha'];

                $dadosUser = $usuarioModel->buscarPorId($idLogado);
                if (!password_verify($atual, $dadosUser['senha'])) {
                    $erro = "Senha atual incorreta.";
                } elseif (strlen($nova) < 6 || !preg_match('/[A-Z]/', $nova) || !preg_match('/[0-9]/', $nova)) {
                    $erro = "Nova senha não cumpre requisitos de segurança.";
                } elseif ($nova !== $conf) {
                    $erro = "Confirmação da nova senha não coincide.";
                } else {
                    $usuarioModel->atualizarSenha($idLogado, $nova);
                    $sucesso = "Senha atualizada com sucesso!";
                }
            }
        }

        $usuario = $usuarioModel->buscarPorId($idLogado);
        $totalPosts = $postModel->contarPorUsuario($idLogado);
        $totalSeguidores = $seguidorModel->contarSeguidores($idLogado);
        $totalSeguindo = $seguidorModel->contarSeguindo($idLogado);

        // Renderização Inline do Perfil próprio
        $this->renderizarMeuPerfilView($usuario, $totalPosts, $totalSeguidores, $totalSeguindo, $erro, $sucesso);
    }

    public function perfilAlheio() {
        if (!isset($_SESSION['usuario_id'])) { header('Location: /Jagtalk/'); exit; }

        $idAlheio = intval($_GET['id'] ?? 0);
        if ($idAlheio === $_SESSION['usuario_id']) { header('Location: /Jagtalk/perfil'); exit; }

        $usuarioModel = new Usuario();
        $postModel = new Post();
        $seguidorModel = new Seguidor();
        $curtidaModel = new Curtida();

        $usuario = $usuarioModel->buscarPorId($idAlheio);
        if (!$usuario) { header('Location: /Jagtalk/feed'); exit; }

        $postsRaw = $postModel->listarPorUsuario($idAlheio);
        $posts = [];
        foreach($postsRaw as $p) {
            $p['total_curtidas'] = $curtidaModel->contarCurtidas($p['id']);
            $posts[] = $p;
        }

        $totalPosts = $postModel->contarPorUsuario($idAlheio);
        $totalSeguidores = $seguidorModel->contarSeguidores($idAlheio);
        $totalSeguindo = $seguidorModel->contarSeguindo($idAlheio);
        $seguindo = $seguidorModel->estaSeguindo($_SESSION['usuario_id'], $idAlheio);

        $this->renderizarPerfilAlheioView($usuario, $posts, $totalPosts, $totalSeguidores, $totalSeguindo, $seguindo);
    }

    private function renderizarMeuPerfilView($usuario, $posts, $seguidores, $seguindo, $erro, $sucesso) {
        $titulo = "Meu Perfil - Jagtalk";
        require __DIR__ . '/../views/templates/header.php';
        ?>
        <div class="container card">
            <h2>Meu Perfil</h2>
            <?php if($erro): ?><div class="alert alert-danger"><?=$erro?></div><?php endif; ?>
            <?php if($sucesso): ?><div class="alert alert-success"><?=$sucesso?></div><?php endif; ?>

            <div style="display:flex; gap:20px; align-items:center;">
                <img src="/Jagtalk/public/uploads/<?=htmlspecialchars($usuario['foto'])?>" class="avatar avatar-large" alt="Foto">
                <div>
                    <h3><?=htmlspecialchars($usuario['nome'])?></h3>
                    <p>@<?=htmlspecialchars($usuario['username'])?> | <?=htmlspecialchars($usuario['email'])?></p>
                    <p>Gênero: <?=$usuario['genero']?> | Nasc: <?=date('d/m/Y', strtotime($usuario['data_nascimento']))?></p>
                </div>
            </div>

            <div class="profile-stats">
                <div class="stat-item"><div class="stat-num"><?=$posts?></div><div>Posts</div></div>
                <div class="stat-item"><div class="stat-num"><?=$seguidores?></div><div>Seguidores</div></div>
                <div class="stat-item"><div class="stat-num"><?=$seguindo?></div><div>Seguindo</div></div>
            </div>
            <hr>
            <form method="POST" enctype="multipart/form-data" class="form-group">
                <label>Alterar Foto de Perfil</label>
                <input type="file" name="foto" class="form-control" required><br><br>
                <button type="submit" class="btn">Atualizar Foto</button>
            </form>
            <hr>
            <form method="POST">
                <h3>Alterar Senha</h3>
                <div class="form-group"><label>Senha Atual</label><input type="password" name="senha_atual" class="form-control" required></div>
                <div class="form-group"><label>Nova Senha</label><input type="password" name="nova_senha" class="form-control" required></div>
                <div class="form-group"><label>Confirmar Nova Senha</label><input type="password" name="confirmar_nova_senha" class="form-control" required></div>
                <button type="submit" class="btn">Salvar Nova Senha</button>
            </form>
        </div>
        <?php
        require __DIR__ . '/../views/templates/footer.php';
    }

    private function renderizarPerfilAlheioView($usuario, $posts, $totalPosts, $totalSeguidores, $totalSeguindo, $seguindo) {
        $titulo = htmlspecialchars($usuario['nome']) . " - Jagtalk";
        require __DIR__ . '/../views/templates/header.php';
        ?>
        <div class="container card">
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <div style="display:flex; gap:20px; align-items:center;">
                    <img src="/Jagtalk/public/uploads/<?=htmlspecialchars($usuario['foto'])?>" class="avatar avatar-large">
                    <div>
                        <h2><?=htmlspecialchars($usuario['nome'])?></h2>
                        <p>@<?=htmlspecialchars($usuario['username'])?></p>
                    </div>
                </div>
                <button class="btn follow-btn <?= $seguindo ? 'btn-secondary' : '' ?>" data-id="<?=$usuario['id']?>">
                    <?= $seguindo ? 'Deixar de Seguir' : 'Seguir' ?>
                </button>
            </div>
            <div class="profile-stats">
                <div class="stat-item"><div class="stat-num"><?=$totalPosts?></div><div>Posts</div></div>
                <div class="stat-item"><div class="stat-num" id="txt-seguidores"><?=$totalSeguidores?></div><div>Seguidores</div></div>
                <div class="stat-item"><div class="stat-num"><?=$totalSeguindo?></div><div>Seguindo</div></div>
            </div>
            <hr>
            <h3>Posts de <?=htmlspecialchars($usuario['nome'])?></h3>
            <?php if(empty($posts)): ?><p>Este usuário ainda não publicou nada.</p><?php endif; ?>
            <?php foreach($posts as $p): ?>
                <div class="card">
                    <p><?=htmlspecialchars($p['conteudo'])?></p>
                    <small style="color:#78716c;">Curtidas: <?=$p['total_curtidas']?> | <?=date('d/m/Y H:i', strtotime($p['created_at']))?></small>
                </div>
            <?php endforeach; ?>
        </div>
        <?php
        require __DIR__ . '/../views/templates/footer.php';
    }
}