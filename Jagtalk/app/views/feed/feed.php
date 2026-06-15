<?php $titulo = "Feed - Jagtalk"; require __DIR__ . '/../templates/header.php'; ?>
<div class="container">
    <div class="card">
        <div style="display:flex; gap:10px; align-items:center; margin-bottom:10px;">
            <img src="/Jagtalk/public/uploads/<?= htmlspecialchars($usuarioLogado['foto']) ?>" class="avatar">
            <strong>O que você está pensando, <?= htmlspecialchars($usuarioLogado['nome']) ?>?</strong>
        </div>
        <form method="POST" action="/Jagtalk/feed">
            <div class="form-group">
                <textarea name="conteudo" class="form-control" rows="3" placeholder="Compartilhe algo selvagem..." required></textarea>
            </div>
            <button type="submit" class="btn">Publicar Post</button>
        </form>
    </div>

    <h3>Publicações recentes</h3>
    <?php if(empty($posts)): ?><p>Nenhum post no seu feed ainda. Comece a seguir outros jaguares!</p><?php endif; ?>
    
    <?php foreach($posts as $p): ?>
        <div class="card">
            <div class="post-header">
                <img src="/Jagtalk/public/uploads/<?=$p['foto']?>" class="avatar">
                <div class="user-info">
                    <h4><a href="/Jagtalk/usuario?id=<?=$p['usuario_id']?>" style="color:var(--dark-jaguar); text-decoration:none;"><?=htmlspecialchars($p['nome'])?></a></h4>
                    <span>@<?=htmlspecialchars($p['username'])?> &bull; <?=date('d/m/Y H:i', strtotime($p['created_at']))?></span>
                </div>
            </div>
            <div class="post-content" style="margin: 15px 0;">
                <p><?=nl2br(htmlspecialchars($p['conteudo']))?></p>
            </div>
            <div class="post-actions">
                <button class="like-btn <?=$p['curtiu'] ? 'liked' : ''?>" data-id="<?=$p['id']?>">
                    🐾 Curtir (<span class="like-count"><?=$p['total_curtidas']?></span>)
                </button>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/../templates/footer.php'; ?>