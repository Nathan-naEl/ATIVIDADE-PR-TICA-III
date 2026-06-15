<?php
// app/controllers/AuthController.php
require_once __DIR__ . '/../models/Usuario.php';

class AuthController {
    public function login() {
        $erro = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
            $senha = $_POST['senha'] ?? '';

            if ($email && !empty($senha)) {
                $usuarioModel = new Usuario();
                $usuario = $usuarioModel->buscarPorEmail($email);
                if ($usuario && password_verify($senha, $usuario['senha'])) {
                    $_SESSION['usuario_id'] = $usuario['id'];
                    $_SESSION['usuario_nome'] = $usuario['nome'];
                    header('Location: /Jagtalk/feed');
                    exit;
                }
            }
            $erro = "E-mail ou senha incorretos ou inexistentes.";
        }
        require __DIR__ . '/../views/auth/login.php';
    }

    public function cadastro() {
        $erro = '';
        $valores = $_POST; // Preserva preenchimento

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome = trim($_POST['nome'] ?? '');
            $username = trim($_POST['username'] ?? '');
            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
            $senha = $_POST['senha'] ?? '';
            $conf_senha = $_POST['confirmacao_senha'] ?? '';
            $data_nasc = $_POST['data_nascimento'] ?? '';
            $genero = $_POST['genero'] ?? '';

            // Validações obrigatórias
            if (empty($nome) || empty($username) || empty($email) || empty($senha) || empty($data_nasc) || empty($genero)) {
                $erro = "Todos os campos devem ser preenchidos.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erro = "Formato de e-mail inválido.";
            } elseif (strlen($senha) < 6 || !preg_match('/[A-Z]/', $senha) || !preg_match('/[0-9]/', $senha)) {
                $erro = "A senha deve conter no mínimo 6 caracteres, 1 letra maiúscula e 1 número.";
            } elseif ($senha !== $conf_senha) {
                $erro = "As senhas não coincidem.";
            } else {
                $usuarioModel = new Usuario();
                if ($usuarioModel->buscarPorEmail($email) || $usuarioModel->buscarPorUsername($username)) {
                    $erro = "E-mail ou Username já cadastrado.";
                } else {
                    if ($usuarioModel->criar($nome, $username, $email, $senha, $data_nasc, $genero)) {
                        header('Location: /Jagtalk/');
                        exit;
                    } else {
                        $erro = "Erro interno ao cadastrar.";
                    }
                }
            }
        }
        require __DIR__ . '/../views/auth/cadastro.php';
    }

    public function logout() {
        session_destroy();
        header('Location: /Jagtalk/');
        exit;
    }
}