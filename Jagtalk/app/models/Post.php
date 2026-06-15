<?php
// app/models/Post.php
class Post {
    private $db;
    public function __construct() { $this->db = getConexao(); }

    public function criar($usuario_id, $conteudo) {
        $stmt = $this->db->prepare("INSERT INTO posts (usuario_id, conteudo) VALUES (?, ?)");
        $stmt->bind_param("is", $usuario_id, $conteudo);
        return $stmt->execute();
    }

    public function listarFeed($usuario_id) {
        // Traz posts do próprio usuário + de quem ele segue
        $sql = "SELECT p.*, u.nome, u.username, u.foto 
                FROM posts p 
                JOIN usuarios u ON p.usuario_id = u.id
                WHERE p.usuario_id = ? 
                OR p.usuario_id IN (SELECT seguindo_id FROM seguidores WHERE seguidor_id = ?)
                ORDER BY p.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ii", $usuario_id, $usuario_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function listarPorUsuario($usuario_id) {
        $sql = "SELECT p.*, u.nome, u.username, u.foto 
                FROM posts p 
                JOIN usuarios u ON p.usuario_id = u.id 
                WHERE p.usuario_id = ? 
                ORDER BY p.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function contarPorUsuario($usuario_id) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM posts WHERE usuario_id = ?");
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc()['total'];
    }
}