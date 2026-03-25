<?php
// Copie este arquivo para conexao.php e preencha com seus dados locais
// NÃO versione o conexao.php (já está no .gitignore)
function conectar() {
    $host = "127.0.0.1";
    $user = "root";
    $pass = "1@gustavo";
    $db   = "crud_mvc";
    $port = 3307;

    $conn = new mysqli($host, $user, $pass, $db, $port);

    if ($conn->connect_error) {
        die("Erro de conexão: " . $conn->connect_error);
    }

    $conn->set_charset("utf8");
    return $conn;
}
?>