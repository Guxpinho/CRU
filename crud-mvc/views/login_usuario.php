<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – Sistema</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
       
</head>
<body>
    <div class="card">
        <div class="logo">
            <h1>Sistema <span>MVC</span></h1>
            <p>Faça login para continuar</p>
        </div>

        <?php if (isset($_GET['erro']) && $_GET['erro'] == 1): ?>
            <div class="alert">❌ Email ou senha incorretos.</div>
        <?php endif; ?>
        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'cadastrado'): ?>
            <div class="success">✅ Cadastro realizado! Faça login.</div>
        <?php endif; ?>

        <form action="?action=autenticar" method="POST">
            <div class="field">
                <label>Email</label>
                <input type="email" name="email" required placeholder="seu@email.com">
            </div>
            <div class="field">
                <label>Senha</label>
                <input type="password" name="senha" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn">Entrar →</button>
        </form>

        <div class="footer-link">
            Não tem conta?
            <form action="?action=cadastrar" method="POST" id="fCad" style="display:inline"></form>
            <a href="#" onclick="document.getElementById('modalCad').style.display='flex'">Cadastrar-se</a>
        </div>
    </div>

    <!-- Modal Cadastro -->
    <div id="modalCad" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);align-items:center;justify-content:center;z-index:999">
        <div class="card" style="animation:fadeUp .4s both">
            <div class="logo"><h1>Novo <span>Cadastro</span></h1></div>
            <form action="?action=cadastrar" method="POST">
                <div class="field"><label>Nome</label><input type="text" name="nome" required placeholder="Seu nome"></div>
                <div class="field"><label>Email</label><input type="email" name="email" required placeholder="seu@email.com"></div>
                <div class="field"><label>Senha</label><input type="password" name="senha" required placeholder="Mínimo 6 caracteres" minlength="6"></div>
                <div class="field">
                    <label>Papel</label>
                    <select name="papel" style="width:100%;padding:.8em 1em;background:#0a0a0f;border:1px solid var(--border);border-radius:.5em;color:var(--text);font-family:inherit;font-size:.95rem">
                        <option value="Cliente">Cliente</option>
                        <option value="Administrador">Administrador</option>
                    </select>
                </div>
                <button type="submit" class="btn">Criar Conta</button>
            </form>
            <div class="footer-link" style="margin-top:1rem">
                <a href="#" onclick="document.getElementById('modalCad').style.display='none'">← Voltar ao login</a>
            </div>
        </div>
    </div>
</body>
</html>
