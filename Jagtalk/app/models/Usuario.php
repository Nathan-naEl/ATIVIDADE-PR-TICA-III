<?php
// app/models/Usuario.php
class Usuario {
    private $db;

    public function __construct() { $this->db = getConexao(); }

    public function buscarPorEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function buscarPorUsername($username) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function buscarPorId($id) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function criar($nome, $username, $email, $senha, $data_nasc, $genero) {
        $senhaHash = password_hash($senha, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("INSERT INTO usuarios (nome, username, email, senha, data_nascimento, genero) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $nome, $username, $email, $senhaHash, $data_nasc, $genero);
        return $stmt->execute();
    }

    public function atualizarFoto($id, $fotoNome) {
        $stmt = $this->db->prepare("UPDATE usuarios SET foto = ? WHERE id = ?");
        $stmt->bind_param("si", $fotoNome, $id);
        return $stmt->execute();
    }

    public function atualizarSenha($id, $novaSenha) {
        $senhaHash = password_hash($novaSenha, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("UPDATE usuarios SET senha = ? WHERE id = ?");
        $stmt->bind_param("si", $senhaHash, $id);
        return $stmt->execute();
    }

    public function pesquisar($termo) {
        $busca = "%" . $termo . "%";
        $stmt = $this->db->prepare("SELECT id, nome, username, foto FROM usuarios WHERE nome LIKE ? OR username LIKE ?");
        $stmt->bind_param("ss", $busca, $busca);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}