<?php
// app/models/Seguidor.php
class Seguidor {
    private $db;
    public function __construct() { $this->db = getConexao(); }

    public function alternarFollow($seguidor_id, $seguindo_id) {
        if ($seguidor_id == $seguindo_id) return false;

        $stmt = $this->db->prepare("SELECT id FROM seguidores WHERE seguidor_id = ? AND seguindo_id = ?");
        $stmt->bind_param("ii", $seguidor_id, $seguindo_id);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows > 0) {
            $del = $this->db->prepare("DELETE FROM seguidores WHERE seguidor_id = ? AND seguindo_id = ?");
            $del->bind_param("ii", $seguidor_id, $seguindo_id);
            $del->execute();
            return false; // Deixou de seguir
        } else {
            $ins = $this->db->prepare("INSERT INTO seguidores (seguidor_id, seguindo_id) VALUES (?, ?)");
            $ins->bind_param("ii", $seguidor_id, $seguindo_id);
            $ins->execute();
            return true; // Seguiu
        }
    }

    public function estaSeguindo($seguidor_id, $seguindo_id) {
        $stmt = $this->db->prepare("SELECT id FROM seguidores WHERE seguidor_id = ? AND seguindo_id = ?");
        $stmt->bind_param("ii", $seguidor_id, $seguindo_id);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function contarSeguidores($usuario_id) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM seguidores WHERE seguindo_id = ?");
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc()['total'];
    }

    public function contarSeguindo($usuario_id) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM seguidores WHERE seguidor_id = ?");
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc()['total'];
    }
}