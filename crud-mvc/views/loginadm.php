<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    
</head>
<body>
    <div class="card">
        <div class="logo">
            <div class="icon">🛡️</div>
            <h1>Área <span>Admin</span></h1>
            <p>Acesso restrito a administradores</p>
        </div>

        <?php if (isset($_GET['erro'])): ?>
            <div class="alert">❌ Credenciais inválidas ou sem permissão de admin.</div>
        <?php endif; ?>

        <form action="?action=autenticar" method="POST">
            <div class="field">
                <label>Email Admin</label>
                <input type="email" name="email" required placeholder="admin@admin.com">
            </div>
            <div class="field">
                <label>Senha</label>
                <input type="password" name="senha" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn">🔐 Acessar Painel</button>
        </form>

        <div class="footer-link">
            <a href="../index.php">← Voltar ao início</a>
        </div>
    </div>
</body>
</html>
