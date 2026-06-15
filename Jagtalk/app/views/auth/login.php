<?php $titulo = "Login - Jagtalk"; require __DIR__ . '/../templates/header.php'; ?>
<div class="container" style="max-width: 450px;">
    <div class="card">
        <h2 style="text-align: center; color: var(--dark-jaguar);">Entrar no Jagtalk</h2>
        <?php if(!empty($erro)): ?><div class="alert alert-danger"><?=$erro?></div><?php endif; ?>
        
        <form method="POST" action="/Jagtalk/">
            <div class="form-group">
                <label>E-mail</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Senha</label>
                <input type="password" name="senha" class="form-control" required>
            </div>
            <button type="submit" class="btn" style="width:100%;">Conectar</button>
        </form>
        <p style="text-align:center; margin-top:15px;">Não tem uma conta? <a href="/Jagtalk/cadastro" style="color:var(--primary-jaguar);">Cadastre-se</a></p>
    </div>
</div>
<?php require __DIR__ . '/../templates/footer.php'; ?>