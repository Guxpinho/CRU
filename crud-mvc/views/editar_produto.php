<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

</head>
<body>
    <nav>
        <div class="nav-brand">Sistema <span>MVC</span></div>
        <a href="../controllers/ProdutosController.php?action=listar">← Voltar à lista</a>
    </nav>

    <main>
        <h1>✏️ Editar <span>Produto</span></h1>

        <?php if (isset($_GET['erro'])): ?>
            <div class="alert">❌ Erro ao atualizar produto.</div>
        <?php endif; ?>

        <div class="card">
            <form action="?action=atualizar" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $produto['ID'] ?>">
                <div class="grid-2">
                    <div class="field full">
                        <label>Nome do Produto *</label>
                        <input type="text" name="nome" required value="<?= htmlspecialchars($produto['NOME']) ?>">
                    </div>
                    <div class="field full">
                        <label>Descrição</label>
                        <textarea name="descricao"><?= htmlspecialchars($produto['DESCRICAO']) ?></textarea>
                    </div>
                    <div class="field">
                        <label>Fornecedor</label>
                        <input type="text" name="fornecedor" value="<?= htmlspecialchars($produto['FORNECEDOR']) ?>">
                    </div>
                    <div class="field">
                        <label>Fabricante</label>
                        <input type="text" name="fabricante" value="<?= htmlspecialchars($produto['FABRICANTE']) ?>">
                    </div>
                    <div class="field">
                        <label>Quantidade</label>
                        <input type="number" name="quantidade" min="0" value="<?= $produto['QUANTIDADE'] ?>">
                    </div>
                    <div class="field">
                        <label>Status</label>
                        <select name="status_pro">
                            <option value="Ativo" <?= $produto['STATUS_PRO']==='Ativo'?'selected':'' ?>>Ativo</option>
                            <option value="Inativo" <?= $produto['STATUS_PRO']==='Inativo'?'selected':'' ?>>Inativo</option>
                        </select>
                    </div>
                    <div class="field">
                        <label>Preço de Custo (R$) *</label>
                        <input type="number" name="preco" required step="0.01" min="0" value="<?= $produto['PRECO'] ?>">
                    </div>
                    <div class="field">
                        <label>Margem de Lucro (%)</label>
                        <input type="number" name="margem" step="0.01" min="0" value="<?= $produto['MARGEM'] ?>">
                    </div>
                    <div class="field full">
                        <label>Imagem do Produto</label>
                        <?php if (!empty($produto['IMAGEM'])): ?>
                            <div class="current-img">
                                <img src="../app/img/<?= htmlspecialchars($produto['IMAGEM']) ?>" alt="Imagem atual">
                                <span>Imagem atual — envie uma nova para substituir</span>
                            </div>
                        <?php endif; ?>
                        <label class="file-label" for="imagem">📷 Escolher nova imagem</label>
                        <input type="file" id="imagem" name="imagem" accept="image/*" onchange="previewImg(this)">
                        <img id="preview" src="" alt="Preview">
                    </div>
                </div>
                <div class="actions">
                    <button type="submit" class="btn btn-primary">💾 Atualizar Produto</button>
                    <a href="?action=listar" class="btn btn-ghost">Cancelar</a>
                </div>
            </form>
        </div>
    </main>

    <script>
    function previewImg(input) {
        const preview = document.getElementById('preview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => { preview.src = e.target.result; preview.style.display='block'; };
            reader.readAsDataURL(input.files[0]);
            document.querySelector('.file-label').textContent = '✅ ' + input.files[0].name;
        }
    }
    </script>
</body>
</html>
