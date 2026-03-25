<?php
session_start();
require_once __DIR__ . '/../models/Produtos.php';

// Verifica login
if (!isset($_SESSION['usuario'])) {
    header('Location: ../index.php');
    exit;
}

$model  = new Produtos();
$action = $_GET['action'] ?? 'listar';

switch ($action) {

    // ── LISTAR ──────────────────────────────────────────────
    case 'listar':
        $produtos = $model->listar();
        require_once __DIR__ . '/../views/listar_produto.php';
        break;

    // ── CRIAR – exibe form ──────────────────────────────────
    case 'criar':
        require_once __DIR__ . '/../views/criar_produto.php';
        break;

    // ── SALVAR novo produto ─────────────────────────────────
    case 'salvar':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $imagem = null;
            if (!empty($_FILES['imagem']['name'])) {
                $imagem = processarImagem($_FILES['imagem']);
            }
            if ($model->criar($_POST, $imagem)) {
                header('Location: ?action=listar&msg=criado');
            } else {
                header('Location: ?action=criar&erro=1');
            }
            exit;
        }
        break;

    // ── EDITAR – exibe form ─────────────────────────────────
    case 'editar':
        $produto = $model->buscarPorId($_GET['id']);
        if (!$produto) { header('Location: ?action=listar'); exit; }
        require_once __DIR__ . '/../views/editar_produto.php';
        break;

    // ── ATUALIZAR produto ───────────────────────────────────
    case 'atualizar':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id     = intval($_POST['id']);
            $imagem = null;
            if (!empty($_FILES['imagem']['name'])) {
                $imagem = processarImagem($_FILES['imagem']);
            }
            if ($model->atualizar($id, $_POST, $imagem)) {
                header('Location: ?action=listar&msg=atualizado');
            } else {
                header('Location: ?action=editar&id=' . $id . '&erro=1');
            }
            exit;
        }
        break;

    // ── EXCLUIR ─────────────────────────────────────────────
    case 'excluir':
        $id = intval($_GET['id']);
        $model->excluir($id);
        header('Location: ?action=listar&msg=excluido');
        exit;

    default:
        header('Location: ?action=listar');
        exit;
}

// ── Helper: processa upload de imagem ───────────────────────
function processarImagem($file) {
    $allowed   = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $uploadDir = __DIR__ . '/../app/img/';

    if (!in_array($file['type'], $allowed)) return null;
    if ($file['size'] > 5 * 1024 * 1024) return null; // max 5MB

    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('prod_') . '.' . $ext;
    $dest     = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $dest)) {
        return $filename;
    }
    return null;
}
?>
