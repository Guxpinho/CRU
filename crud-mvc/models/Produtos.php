<?php
require_once __DIR__ . '/../app/config/conexao.php';

class Produtos {

    private $conn;

    public function __construct() {
        $this->conn = conectar();
    }

    // Listar todos os produtos com valor calculado (PRECO + MARGEM%)
    public function listar() {
        $sql = "SELECT *, ROUND(PRECO * (1 + MARGEM/100), 2) AS VALOR_FINAL FROM produto ORDER BY ID DESC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Buscar produto por ID
    public function buscarPorId($id) {
        $id = intval($id);
        $sql = "SELECT * FROM produto WHERE ID = $id";
        $result = $this->conn->query($sql);
        return $result->fetch_assoc();
    }

    // Criar produto
    public function criar($dados, $imagem = null) {
        $nome        = $this->conn->real_escape_string($dados['nome']);
        $descricao   = $this->conn->real_escape_string($dados['descricao']);
        $fornecedor  = $this->conn->real_escape_string($dados['fornecedor']);
        $quantidade  = intval($dados['quantidade']);
        $fabricante  = $this->conn->real_escape_string($dados['fabricante']);
        $preco       = floatval($dados['preco']);
        $margem      = floatval($dados['margem']);
        $status      = $this->conn->real_escape_string($dados['status_pro']);
        $img         = $imagem ? $this->conn->real_escape_string($imagem) : null;
        $imgSql      = $img ? "'$img'" : "NULL";

        $sql = "INSERT INTO produto (NOME, DESCRICAO, FORNECEDOR, QUANTIDADE, FABRICANTE, PRECO, MARGEM, STATUS_PRO, IMAGEM)
                VALUES ('$nome','$descricao','$fornecedor',$quantidade,'$fabricante',$preco,$margem,'$status',$imgSql)";

        return $this->conn->query($sql);
    }

    // Atualizar produto
    public function atualizar($id, $dados, $imagem = null) {
        $id          = intval($id);
        $nome        = $this->conn->real_escape_string($dados['nome']);
        $descricao   = $this->conn->real_escape_string($dados['descricao']);
        $fornecedor  = $this->conn->real_escape_string($dados['fornecedor']);
        $quantidade  = intval($dados['quantidade']);
        $fabricante  = $this->conn->real_escape_string($dados['fabricante']);
        $preco       = floatval($dados['preco']);
        $margem      = floatval($dados['margem']);
        $status      = $this->conn->real_escape_string($dados['status_pro']);

        $imgSql = "";
        if ($imagem) {
            $img    = $this->conn->real_escape_string($imagem);
            $imgSql = ", IMAGEM='$img'";
        }

        $sql = "UPDATE produto SET
                    NOME='$nome', DESCRICAO='$descricao', FORNECEDOR='$fornecedor',
                    QUANTIDADE=$quantidade, FABRICANTE='$fabricante', PRECO=$preco,
                    MARGEM=$margem, STATUS_PRO='$status' $imgSql
                WHERE ID=$id";

        return $this->conn->query($sql);
    }

    // Excluir produto
    public function excluir($id) {
        $id  = intval($id);
        // Busca imagem para deletar o arquivo
        $prod = $this->buscarPorId($id);
        if ($prod && $prod['IMAGEM']) {
            $path = __DIR__ . '/../app/img/' . $prod['IMAGEM'];
            if (file_exists($path)) unlink($path);
        }
        $sql = "DELETE FROM produto WHERE ID=$id";
        return $this->conn->query($sql);
    }
}
?>
