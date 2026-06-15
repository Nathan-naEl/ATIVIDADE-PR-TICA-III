<?php
// app/models/Curtida.php
class Curtida {
    private $db;
    public function __construct() { $this->db = getConexao(); }

    public function alternarCurtida($usuario_id, $post_id) {
        $stmt = $this->db->prepare("SELECT id FROM curtidas WHERE usuario_id = ? AND post_id = ?");
        $stmt->bind_param("ii", $usuario_id, $post_id);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            $stmtDel = $this->db->prepare("DELETE FROM curtidas WHERE usuario_id = ? AND post_id = ?");
            $stmtDel->bind_param("ii", $usuario_id, $post_id);
            $stmtDel->execute();
            return false; // Removeu curtida
        } else {
            $stmtIns = $this->db->prepare("INSERT INTO curtidas (usuario_id, post_id) VALUES (?, ?)");
            $stmtIns->bind_param("ii", $usuario_id, $post_id);
            $stmtIns->execute();
            return true; // Adicionou curtida
        }
    }

    public function contarCurtidas($post_id) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM curtidas WHERE post_id = ?");
        $stmt->bind_param("i", $post_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc()['total'];
    }

    public function usuarioCurtiu($usuario_id, $post_id) {
        $stmt = $this->db->prepare("SELECT id FROM curtidas WHERE usuario_id = ? AND post_id = ?");
        $stmt->bind_param("ii", $usuario_id, $post_id);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }
}