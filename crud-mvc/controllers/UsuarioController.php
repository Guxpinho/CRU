<?php
session_start();
require_once __DIR__ . '/../models/Usuario.php';

$model  = new Usuario();
$action = $_GET['action'] ?? 'login';

switch ($action) {

    // ── EXIBIR login ────────────────────────────────────────
    case 'login':
        if (isset($_SESSION['usuario'])) {
            header('Location: ../controllers/ProdutosController.php?action=listar');
            exit;
        }
        require_once __DIR__ . '/../views/login_usuario.php';
        break;

    // ── LOGIN ADM ────────────────────────────────────────────
    case 'loginadm':
        require_once __DIR__ . '/../views/loginadm.php';
        break;

    // ── PROCESSAR login ─────────────────────────────────────
    case 'autenticar':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario = $model->login($_POST['email'], $_POST['senha']);
            if ($usuario) {
                $_SESSION['usuario'] = $usuario;
                header('Location: ../controllers/ProdutosController.php?action=listar');
            } else {
                header('Location: ?action=login&erro=1');
            }
            exit;
        }
        break;

    // ── LOGOUT ──────────────────────────────────────────────
    case 'logout':
        session_destroy();
        header('Location: ../index.php');
        exit;

    // ── CADASTRAR usuário ───────────────────────────────────
    case 'cadastrar':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($model->criar($_POST)) {
                header('Location: ?action=login&msg=cadastrado');
            } else {
                header('Location: ?action=login&erro=2');
            }
            exit;
        }
        break;

    // ── ATUALIZAR papel do usuário ──────────────────────────
    case 'atualizar_papel':
        // Somente admin pode fazer isso
        if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['PAPEL'] !== 'Administrador') {
            header('Location: ../controllers/ProdutosController.php?action=listar');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id    = intval($_POST['id']);
            $papel = $_POST['papel'];
            $foto  = null;

            if (!empty($_FILES['foto']['name'])) {
                $foto = processarFoto($_FILES['foto']);
            }

            if ($model->atualizarPapelFoto($id, $papel, $foto)) {
                // Atualiza sessão se for o próprio usuário
                if ($_SESSION['usuario']['ID'] == $id) {
                    $_SESSION['usuario'] = $model->buscarPorId($id);
                }
                header('Location: ?action=gerenciar&msg=atualizado');
            } else {
                header('Location: ?action=gerenciar&erro=1');
            }
            exit;
        }
        break;

    // ── GERENCIAR usuários (admin) ──────────────────────────
    case 'gerenciar':
        if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['PAPEL'] !== 'Administrador') {
            header('Location: ../controllers/ProdutosController.php?action=listar');
            exit;
        }
        $usuarios = $model->listar();
        require_once __DIR__ . '/../views/usuario_reserva';
        break;

    // ── VER produtos como cliente ───────────────────────────
    case 'vizualizar':
        if (!isset($_SESSION['usuario'])) {
            header('Location: ?action=login');
            exit;
        }
        require_once __DIR__ . '/../models/Produtos.php';
        $modelP   = new Produtos();
        $produtos = $modelP->listar();
        require_once __DIR__ . '/../views/vizua_prod_usuario.php';
        break;

    default:
        header('Location: ?action=login');
        exit;
}

// ── Helper: upload de foto de perfil ────────────────────────
function processarFoto($file) {
    $allowed   = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $uploadDir = __DIR__ . '/../app/img/';

    if (!in_array($file['type'], $allowed)) return null;
    if ($file['size'] > 3 * 1024 * 1024) return null;

    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('user_') . '.' . $ext;
    $dest     = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $dest)) {
        return $filename;
    }
    return null;
}
?>
