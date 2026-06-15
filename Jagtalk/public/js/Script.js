// public/js/script.js
document.addEventListener('DOMContentLoaded', () => {
    // Gerenciamento dinâmico de Curtidas via AJAX
    document.querySelectorAll('.like-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const postId = this.dataset.id;
            const countSpan = this.querySelector('.like-count');
            
            fetch('/Jagtalk/feed', { 
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `action=like&post_id=${postId}`
            })
            .then(res => res.json())
            .then(data => {
                if (data.sucesso) {
                    countSpan.textContent = data.total_curtidas;
                    if (data.curtiu) {
                        this.classList.add('liked');
                    } else {
                        this.classList.remove('liked');
                    }
                }
            })
            .catch(err => console.error("Erro na requisição AJAX:", err));
        });
    });

    // Gerenciamento dinâmico de Follow via AJAX
    document.querySelectorAll('.follow-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const userId = this.dataset.id;
            
            fetch('/Jagtalk/usuarios', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `action=toggle_follow&usuario_id=${userId}`
            })
            .then(res => res.json())
            .then(data => {
                if (data.sucesso) {
                    if (data.seguindo) {
                        this.textContent = 'Deixar de Seguir';
                        this.classList.remove('btn');
                        this.classList.add('btn-secondary');
                    } else {
                        this.textContent = 'Seguir';
                        this.classList.remove('btn-secondary');
                        this.classList.add('btn');
                    }
                    // Atualização opcional de contadores em tela de perfil alheio
                    const seguidorContador = document.getElementById('txt-seguidores');
                    if (seguidorContador) {
                        seguidorContador.textContent = data.total_seguidores;
                    }
                }
            })
            .catch(err => console.error("Erro na requisição AJAX:", err));
        });
    });
});