<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Produto</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
   
</head>
<body>
    <nav>
        <div class="nav-brand">Sistema <span>MVC</span></div>
        <a href="../controllers/ProdutosController.php?action=listar">← Voltar à lista</a>
    </nav>

    <main>
        <h1>+ Novo <span>Produto</span></h1>

        <?php if (isset($_GET['erro'])): ?>
            <div class="alert">❌ Erro ao criar produto. Verifique os dados.</div>
        <?php endif; ?>

        <div class="card">
            <form action="?action=salvar" method="POST" enctype="multipart/form-data">
                <div class="grid-2">
                    <div class="field full">
                        <label>Nome do Produto *</label>
                        <input type="text" name="nome" required placeholder="Ex: Notebook Dell Inspiron">
                    </div>
                    <div class="field full">
                        <label>Descrição</label>
                        <textarea name="descricao" placeholder="Descreva o produto..."></textarea>
                    </div>
                    <div class="field">
                        <label>Fornecedor</label>
                        <input type="text" name="fornecedor" placeholder="Nome do fornecedor">
                    </div>
                    <div class="field">
                        <label>Fabricante</label>
                        <input type="text" name="fabricante" placeholder="Nome do fabricante">
                    </div>
                    <div class="field">
                        <label>Quantidade</label>
                        <input type="number" name="quantidade" value="0" min="0">
                    </div>
                    <div class="field">
                        <label>Status</label>
                        <select name="status_pro">
                            <option value="Ativo">Ativo</option>
                            <option value="Inativo">Inativo</option>
                        </select>
                    </div>
                    <div class="field">
                        <label>Preço de Custo (R$) *</label>
                        <input type="number" name="preco" required step="0.01" min="0" placeholder="0.00">
                    </div>
                    <div class="field">
                        <label>Margem de Lucro (%)</label>
                        <input type="number" name="margem" step="0.01" min="0" value="0" placeholder="Ex: 30">
                    </div>
                    <div class="field full">
                        <label>Imagem do Produto</label>
                        <label class="file-label" for="imagem">
                            📷 Clique para escolher uma imagem
                        </label>
                        <input type="file" id="imagem" name="imagem" accept="image/*" onchange="previewImg(this)">
                        <img id="preview" src="" alt="Preview">
                    </div>
                </div>
                <div class="actions">
                    <button type="submit" class="btn btn-primary">💾 Salvar Produto</button>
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
