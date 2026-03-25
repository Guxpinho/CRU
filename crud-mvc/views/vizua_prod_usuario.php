<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vitrine de Produtos</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    
</head>
<body>
    <nav>
        <div class="nav-brand">Sistema <span>MVC</span></div>
        <div class="nav-right">
            <a href="../controllers/ProdutosController.php?action=listar">📋 Painel</a>
            <div class="user-tag">
                <span style="font-size:.82rem;color:var(--muted)"><?= htmlspecialchars($_SESSION['usuario']['NOME']) ?></span>
                <?php if (!empty($_SESSION['usuario']['FOTO'])): ?>
                    <img src="../app/img/<?= htmlspecialchars($_SESSION['usuario']['FOTO']) ?>" alt="Foto">
                <?php else: ?>
                    <div class="avatar-ph"><?= strtoupper(substr($_SESSION['usuario']['NOME'],0,1)) ?></div>
                <?php endif; ?>
            </div>
            <a href="../controllers/UsuarioController.php?action=logout">🚪 Sair</a>
        </div>
    </nav>

    <main>
        <div class="page-header">
            <h1>🛒 Vitrine de <span>Produtos</span></h1>
            <p>Olá, <?= htmlspecialchars($_SESSION['usuario']['NOME']) ?>! Confira nossos produtos disponíveis.</p>
        </div>

        <?php
        $ativos = array_filter($produtos, fn($p) => $p['STATUS_PRO'] === 'Ativo');
        if (empty($ativos)):
        ?>
            <div class="empty">
                <div class="icon">📭</div>
                <p>Nenhum produto disponível no momento.</p>
            </div>
        <?php else: ?>
        <div class="grid">
            <?php foreach ($ativos as $p): ?>
            <div class="card">
                <?php if (!empty($p['IMAGEM'])): ?>
                    <img src="../app/img/<?= htmlspecialchars($p['IMAGEM']) ?>" class="card-img" alt="<?= htmlspecialchars($p['NOME']) ?>">
                <?php else: ?>
                    <div class="card-img-ph">📦</div>
                <?php endif; ?>
                <div class="card-body">
                    <h3><?= htmlspecialchars($p['NOME']) ?></h3>
                    <p class="desc"><?= htmlspecialchars($p['DESCRICAO'] ?: 'Sem descrição disponível.') ?></p>
                    <div class="meta">
                        <span>🏭 <?= htmlspecialchars($p['FABRICANTE'] ?: '—') ?></span>
                        <span class="badge badge-ativo">Disponível</span>
                    </div>
                    <div class="prices">
                        <div class="price-row">
                            <span class="label">Margem:</span>
                            <span><?= number_format($p['MARGEM'],1) ?>%</span>
                        </div>
                        <div class="price-row">
                            <span class="label">Valor Final:</span>
                            <span class="price-final">R$ <?= number_format($p['VALOR_FINAL'],2,',','.') ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </main>
</body>
</html>
