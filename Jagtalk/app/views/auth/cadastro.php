<?php $titulo = "Cadastro - Jagtalk"; require __DIR__ . '/../templates/header.php'; ?>

<div class="container" style="max-width: 500px;">
    <div class="card">
        <h2 style="text-align: center; color: var(--dark-jaguar);">Criar Conta no Jagtalk</h2>
        
        <?php if(!empty($erro)): ?>
            <div class="alert alert-danger"><?=$erro?></div>
        <?php endif; ?>

        <form method="POST" action="/Jagtalk/cadastro">
            <div class="form-group">
                <label>Nome Completo</label>
                <input type="text" name="nome" class="form-control" value="<?=htmlspecialchars($_POST['nome'] ?? '')?>" required>
            </div>
            
            <div class="form-group">
                <label>Nome de Usuário (username)</label>
                <input type="text" name="username" class="form-control" value="<?=htmlspecialchars($_POST['username'] ?? '')?>" required>
            </div>
            
            <div class="form-group">
                <label>E-mail</label>
                <input type="email" name="email" class="form-control" value="<?=htmlspecialchars($_POST['email'] ?? '')?>" required>
            </div>
            
            <div class="form-group">
                <label>Senha (Min. 6 Caracteres, 1 Maiúscula, 1 Número)</label>
                <input type="password" name="senha" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label>Confirmação de Senha</label>
                <input type="password" name="confirmacao_senha" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label>Data de Nascimento</label>
                <input type="date" name="data_nascimento" class="form-control" value="<?=htmlspecialchars($_POST['data_nascimento'] ?? '')?>" required>
            </div>
            
            <div class="form-group">
                <label>Gênero</label>
                <select name="genero" class="form-control" required>
                    <option value="">Selecione...</option>
                    <option value="Feminino" <?=(isset($_POST['genero']) && $_POST['genero']=='Feminino')?'selected':''?>>Feminino</option>
                    <option value="Masculino" <?=(isset($_POST['genero']) && $_POST['genero']=='Masculino')?'selected':''?>>Masculino</option>
                    <option value="Outro" <?=(isset($_POST['genero']) && $_POST['genero']=='Outro')?'selected':''?>>Outro</option>
                </select>
            </div>
            
            <button type="submit" class="btn" style="width:100%;">Finalizar Cadastro</button>
        </form>
        
        <p style="text-align:center; margin-top:15px;">Já tem uma conta? <a href="/Jagtalk/" style="color:var(--primary-jaguar);">Faça Login</a></p>
    </div>
</div>

<?php require __DIR__ . '/../templates/footer.php'; ?>