<?php
// app/controllers/BuscaController.php
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Seguidor.php';

class BuscaController {
    public function buscar() {
        if (!isset($_SESSION['usuario_id'])) { header('Location: /Jagtalk/'); exit; }

        $usuarioModel = new Usuario();
        $seguidorModel = new Seguidor();
        $usuariosEncontrados = [];
        $pesquisou = false;

        // AJAX Follow logic inserido no escopo do endpoint POST de busca
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'toggle_follow') {
            $idAlheio = intval($_POST['usuario_id']);
            $status = $seguidorModel->alternarFollow($_SESSION['usuario_id'], $idAlheio);
            $totalSeguidores = $seguidorModel->contarSeguidores($idAlheio);
            echo json_encode(['sucesso' => true, 'seguindo' => $status, 'total_seguidores' => $totalSeguidores]);
            exit;
        }

        if (isset($_GET['query'])) {
            $pesquisou = true;
            $termo = trim(filter_input(INPUT_GET, 'query', FILTER_SANITIZE_SPECIAL_CHARS));
            if (!empty($termo)) {
                $usuariosEncontrados = $usuarioModel->pesquisar($termo);
            }
        }

        $this->renderizarBuscaView($usuariosEncontrados, $pesquisou, $seguidorModel);
    }

    private function renderizarBuscaView($usuarios, $pesquisou, $seguidorModel) {
        $titulo = "Buscar Usuários - Jagtalk";
        require __DIR__ . '/../views/templates/header.php';
        ?>
        <div class="container card">
            <h2>Buscar Conexões na Jagtalk</h2>
            <form method="GET" action="/Jagtalk/usuarios" style="display:flex; gap:10px;">
                <input type="text" name="query" class="form-control" placeholder="Procure por nome ou username..." value="<?=htmlspecialchars($_GET['query'] ?? '')?>" required>
                <button type="submit" class="btn">Buscar</button>
            </form>
            <br>
            <?php if($pesquisou && empty($usuarios)): ?>
                <div class="alert alert-danger">Nenhum jaguar foi encontrado com esse nome.</div>
            <?php endif; ?>

            <?php foreach($usuarios as $u): 
                if($u['id'] == $_SESSION['usuario_id']) continue; // Não lista a si mesmo
                $estaSeguindo = $seguidorModel->estaSeguindo($_SESSION['usuario_id'], $u['id']);
            ?>
                <div class="card" style="display:flex; justify-content:between; align-items:center; flex-direction:row; justify-content:space-between;">
                    <div style="display:flex; gap:15px; align-items:center;">
                        <img src="/Jagtalk/public/uploads/<?=$u['foto']?>" class="avatar">
                        <div>
                            <strong><?=htmlspecialchars($u['nome'])?></strong><br>
                            <span style="color:#78716c;">@<?=htmlspecialchars($u['username'])?></span>
                        </div>
                    </div>
                    <div>
                        <button class="btn follow-btn <?= $estaSeguindo ? 'btn-secondary' : '' ?>" data-id="<?=$u['id']?>">
                            <?= $estaSeguindo ? 'Deixar de Seguir' : 'Seguir' ?>
                        </button>
                        <a href="/Jagtalk/usuario?id=<?=$u['id']?>" class="btn" style="background-color:var(--dark-jaguar); text-decoration:none;">Perfil</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php
        require __DIR__ . '/../views/templates/footer.php';
    }
}