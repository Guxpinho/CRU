<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos – Sistema MVC</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }
        :root {
            --bg:#0a0a0f; --surface:#13131a; --border:#1e1e2e;
            --accent:#6c47ff; --accent2:#ff4778; --text:#e8e8f0; --muted:#6b6b82;
            --green:#22d3a0; --yellow:#f59e0b;
        }
        body { font-family:'DM Sans',sans-serif; background:var(--bg); color:var(--text); min-height:100vh; }

        /* NAV */
        nav {
            background:var(--surface); border-bottom:1px solid var(--border);
            padding:.9rem 2rem; display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap;
        }
        .nav-brand { font-family:'Syne',sans-serif; font-weight:800; font-size:1.1rem; }
        .nav-brand span { color:var(--accent); }
        .nav-user { display:flex; align-items:center; gap:.8rem; }
        .nav-user img { width:34px; height:34px; border-radius:50%; object-fit:cover; border:2px solid var(--accent); }
        .nav-user .avatar-placeholder { width:34px; height:34px; border-radius:50%; background:var(--accent); display:flex; align-items:center; justify-content:center; font-weight:700; font-size:.85rem; color:#fff; }
        .nav-links { display:flex; gap:.5rem; flex-wrap:wrap; }
        .nav-links a { color:var(--muted); text-decoration:none; font-size:.85rem; padding:.4em .9em; border-radius:.4em; transition:all .2s; }
        .nav-links a:hover, .nav-links a.active { color:var(--text); background:rgba(108,71,255,.15); }

        /* MAIN */
        main { max-width:1200px; margin:0 auto; padding:2rem 1.5rem; }
        .page-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:2rem; flex-wrap:wrap; gap:1rem; }
        .page-header h1 { font-family:'Syne',sans-serif; font-size:1.8rem; font-weight:800; }
        .page-header h1 span { color:var(--accent); }

        .btn {
            display:inline-flex; align-items:center; gap:.4rem;
            padding:.7em 1.4em; border-radius:.5em; font-family:'Syne',sans-serif;
            font-weight:700; font-size:.85rem; text-decoration:none; cursor:pointer; border:none; transition:all .2s;
        }
        .btn-primary { background:var(--accent); color:#fff; box-shadow:0 0 20px rgba(108,71,255,.3); }
        .btn-primary:hover { background:#7d5eff; transform:translateY(-1px); }
        .btn-danger { background:rgba(255,71,120,.15); color:var(--accent2); border:1px solid rgba(255,71,120,.3); }
        .btn-danger:hover { background:var(--accent2); color:#fff; }
        .btn-edit { background:rgba(108,71,255,.12); color:var(--accent); border:1px solid rgba(108,71,255,.25); }
        .btn-edit:hover { background:var(--accent); color:#fff; }
        .btn-sm { padding:.45em .9em; font-size:.78rem; }

        /* ALERTS */
        .alert { padding:.8em 1.2em; border-radius:.5em; font-size:.85rem; margin-bottom:1.5rem; }
        .alert-success { background:rgba(34,211,160,.1); border:1px solid rgba(34,211,160,.3); color:#22d3a0; }
        .alert-danger { background:rgba(255,71,120,.1); border:1px solid rgba(255,71,120,.3); color:var(--accent2); }

        /* TABLE */
        .table-wrap { background:var(--surface); border:1px solid var(--border); border-radius:1rem; overflow:hidden; }
        table { width:100%; border-collapse:collapse; }
        thead { background:rgba(108,71,255,.08); }
        th { padding:1em 1.2em; text-align:left; font-size:.75rem; font-weight:600; text-transform:uppercase; letter-spacing:.06em; color:var(--muted); white-space:nowrap; }
        td { padding:.9em 1.2em; font-size:.9rem; border-top:1px solid var(--border); vertical-align:middle; }
        tr:hover td { background:rgba(108,71,255,.04); }
        .prod-img { width:48px; height:48px; border-radius:.5em; object-fit:cover; border:1px solid var(--border); }
        .img-placeholder { width:48px; height:48px; border-radius:.5em; background:var(--border); display:flex; align-items:center; justify-content:center; font-size:1.3rem; }
        .badge { display:inline-block; padding:.25em .7em; border-radius:2em; font-size:.72rem; font-weight:600; }
        .badge-ativo { background:rgba(34,211,160,.15); color:#22d3a0; border:1px solid rgba(34,211,160,.3); }
        .badge-inativo { background:rgba(255,71,120,.1); color:var(--accent2); border:1px solid rgba(255,71,120,.3); }
        .price { color:var(--green); font-weight:600; }
        .final-price { color:var(--yellow); font-weight:700; }
        .actions { display:flex; gap:.5rem; }
        .empty { text-align:center; padding:4rem; color:var(--muted); }
        .empty .icon { font-size:3rem; margin-bottom:1rem; }
    </style>
</head>
<body>
    <nav>
        <div class="nav-brand">Sistema <span>MVC</span></div>
        <div class="nav-links">
            <a href="?action=listar" class="active">📦 Produtos</a>
            <?php if ($_SESSION['usuario']['PAPEL'] === 'Administrador'): ?>
                <a href="../controllers/UsuarioController.php?action=gerenciar">👥 Usuários</a>
            <?php endif; ?>
            <a href="../controllers/UsuarioController.php?action=vizualizar">🛒 Vitrine</a>
            <a href="../controllers/UsuarioController.php?action=logout">🚪 Sair</a>
        </div>
        <div class="nav-user">
            <span style="font-size:.85rem;color:var(--muted)"><?= htmlspecialchars($_SESSION['usuario']['NOME']) ?></span>
            <?php if (!empty($_SESSION['usuario']['FOTO'])): ?>
                <img src="../app/img/<?= htmlspecialchars($_SESSION['usuario']['FOTO']) ?>" alt="Foto">
            <?php else: ?>
                <div class="avatar-placeholder"><?= strtoupper(substr($_SESSION['usuario']['NOME'],0,1)) ?></div>
            <?php endif; ?>
        </div>
    </nav>

    <main>
        <div class="page-header">
            <h1>📦 Lista de <span>Produtos</span></h1>
            <?php if ($_SESSION['usuario']['PAPEL'] === 'Administrador'): ?>
                <a href="?action=criar" class="btn btn-primary">+ Novo Produto</a>
            <?php endif; ?>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <?php $msgs = ['criado'=>'✅ Produto criado com sucesso!','atualizado'=>'✅ Produto atualizado!','excluido'=>'🗑️ Produto excluído.']; ?>
            <div class="alert alert-success"><?= $msgs[$_GET['msg']] ?? '' ?></div>
        <?php endif; ?>

        <div class="table-wrap">
            <?php if (empty($produtos)): ?>
                <div class="empty">
                    <div class="icon">📭</div>
                    <p>Nenhum produto cadastrado ainda.</p>
                    <?php if ($_SESSION['usuario']['PAPEL'] === 'Administrador'): ?>
                        <a href="?action=criar" class="btn btn-primary" style="margin-top:1rem">+ Criar primeiro produto</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Imagem</th>
                            <th>Nome</th>
                            <th>Fornecedor</th>
                            <th>Qtd</th>
                            <th>Preço</th>
                            <th>Margem</th>
                            <th>Valor Final</th>
                            <th>Status</th>
                            <?php if ($_SESSION['usuario']['PAPEL'] === 'Administrador'): ?>
                                <th>Ações</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produtos as $p): ?>
                        <tr>
                            <td><?= $p['ID'] ?></td>
                            <td>
                                <?php if (!empty($p['IMAGEM'])): ?>
                                    <img src="../app/img/<?= htmlspecialchars($p['IMAGEM']) ?>" class="prod-img" alt="<?= htmlspecialchars($p['NOME']) ?>">
                                <?php else: ?>
                                    <div class="img-placeholder">📦</div>
                                <?php endif; ?>
                            </td>
                            <td><strong><?= htmlspecialchars($p['NOME']) ?></strong></td>
                            <td><?= htmlspecialchars($p['FORNECEDOR']) ?></td>
                            <td><?= $p['QUANTIDADE'] ?></td>
                            <td class="price">R$ <?= number_format($p['PRECO'],2,',','.') ?></td>
                            <td><?= number_format($p['MARGEM'],1) ?>%</td>
                            <td class="final-price">R$ <?= number_format($p['VALOR_FINAL'],2,',','.') ?></td>
                            <td>
                                <span class="badge badge-<?= strtolower($p['STATUS_PRO']) ?>">
                                    <?= $p['STATUS_PRO'] ?>
                                </span>
                            </td>
                            <?php if ($_SESSION['usuario']['PAPEL'] === 'Administrador'): ?>
                            <td>
                                <div class="actions">
                                    <a href="?action=editar&id=<?= $p['ID'] ?>" class="btn btn-edit btn-sm">✏️ Editar</a>
                                    <a href="?action=excluir&id=<?= $p['ID'] ?>" class="btn btn-danger btn-sm"
                                       onclick="return confirm('Confirmar exclusão?')">🗑️</a>
                                </div>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
