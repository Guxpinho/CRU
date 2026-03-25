<?php
require_once __DIR__ . '/../app/config/conexao.php';

class Usuario {

    private $conn;

    public function __construct() {
        $this->conn = conectar();
    }

    // Buscar usuário por email
    public function buscarPorEmail($email) {
        $email = $this->conn->real_escape_string($email);
        $sql   = "SELECT * FROM usuario WHERE EMAIL='$email' LIMIT 1";
        $res   = $this->conn->query($sql);
        return $res->fetch_assoc();
    }

    // Buscar por ID
    public function buscarPorId($id) {
        $id  = intval($id);
        $sql = "SELECT * FROM usuario WHERE ID=$id LIMIT 1";
        $res = $this->conn->query($sql);
        return $res->fetch_assoc();
    }

    // Listar todos os usuários
    public function listar() {
        $sql = "SELECT * FROM usuario ORDER BY ID DESC";
        $res = $this->conn->query($sql);
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    // Criar usuário
    public function criar($dados) {
        $nome  = $this->conn->real_escape_string($dados['nome']);
        $email = $this->conn->real_escape_string($dados['email']);
        $senha = password_hash($dados['senha'], PASSWORD_BCRYPT);
        $papel = $this->conn->real_escape_string($dados['papel'] ?? 'Cliente');

        $sql = "INSERT INTO usuario (NOME, EMAIL, SENHA, PAPEL) VALUES ('$nome','$email','$senha','$papel')";
        return $this->conn->query($sql);
    }

    // Atualizar papel e foto do usuário
    public function atualizarPapelFoto($id, $papel, $foto = null) {
        $id    = intval($id);
        $papel = $this->conn->real_escape_string($papel);

        $fotoSql = "";
        if ($foto) {
            $foto    = $this->conn->real_escape_string($foto);
            $fotoSql = ", FOTO='$foto'";
        }

        $sql = "UPDATE usuario SET PAPEL='$papel' $fotoSql WHERE ID=$id";
        return $this->conn->query($sql);
    }

    // Atualizar dados do usuário
    public function atualizar($id, $dados, $foto = null) {
        $id    = intval($id);
        $nome  = $this->conn->real_escape_string($dados['nome']);
        $email = $this->conn->real_escape_string($dados['email']);
        $papel = $this->conn->real_escape_string($dados['papel']);

        $fotoSql = "";
        if ($foto) {
            $foto    = $this->conn->real_escape_string($foto);
            $fotoSql = ", FOTO='$foto'";
        }

        $sql = "UPDATE usuario SET NOME='$nome', EMAIL='$email', PAPEL='$papel' $fotoSql WHERE ID=$id";
        return $this->conn->query($sql);
    }

    // Login
    public function login($email, $senha) {
        $usuario = $this->buscarPorEmail($email);
        if ($usuario && password_verify($senha, $usuario['SENHA'])) {
            return $usuario;
        }
        return false;
    }
}
?>
