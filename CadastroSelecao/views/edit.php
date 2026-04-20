<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Equipe - Brasileirão</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <div class="logo">BRASILEIRÃO 2026</div>
        <div class="menu">
            <a href="index.php">INÍCIO</a>
            <a href="index.php?action=criar">CADASTRO</a>
            <a href="index.php" class="active">TIMES</a>
        </div>
    </nav>

    <main class="container">
        <h2 class="section-title" style="text-align: center; border: none;">Editar Cadastro da Equipe</h2>
        
        <form action="index.php?action=atualizar" method="POST">
    <input type="hidden" name="id" value="<?= $this->selecao->id ?>">
    
    <label>Nome do Clube:</label>
    <input type="text" name="nome" value="<?= htmlspecialchars($this->selecao->nome) ?>" required>
    
    <label>Grupo / Chave:</label>
    <input type="text" name="grupo" maxlength="1" value="<?= htmlspecialchars($this->selecao->grupo) ?>" required>
    
    <label>Títulos Nacionais:</label>
    <input type="number" name="titulos" value="<?= htmlspecialchars($this->selecao->titulos) ?>">

    <hr style="margin: 20px 0; border: 0; border-top: 1px solid #444;">
    
    <h3>Jogadores</h3>
    <div id="lista-jogadores">
        <?php if (!empty($this->jogadores)): ?>
            <?php foreach ($this->jogadores as $jogador): ?>
                <div class="jogador-input" style="display: flex; gap: 10px; margin-bottom: 10px;">
                    <input type="text" name="jogadores[]" value="<?= htmlspecialchars($jogador['nome']) ?>" placeholder="Nome" style="flex: 3;">
                    <input type="text" name="posicoes[]" value="<?= htmlspecialchars($jogador['posicao']) ?>" placeholder="Posição" style="flex: 1;">
                    <button type="button" onclick="this.parentElement.remove()" style="background:#ff4d4d; color:white; border:none; padding: 5px 10px; cursor:pointer; border-radius:4px;">X</button>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <button type="button" onclick="addJogador()" class="btn btn-secondary" style="margin-top: 10px; margin-bottom: 20px;">
        + Adicionar Jogador
    </button>
    
    <div style="display: flex; gap: 10px; margin-top: 10px;">
        <button type="submit" class="btn" style="flex: 1;">Atualizar Equipe</button>
        <a href="index.php" class="btn btn-secondary" style="text-align: center; flex: 1; padding-top: 12px;">Cancelar</a>
    </div>
</form>

<script>
function addJogador() {
    const container = document.getElementById('lista-jogadores');
    const div = document.createElement('div');
    div.className = 'jogador-input';
    div.style = "display: flex; gap: 10px; margin-bottom: 10px;";
    div.innerHTML = `
        <input type="text" name="jogadores[]" placeholder="Nome" style="flex: 3;">
        <input type="text" name="posicoes[]" placeholder="Posição" style="flex: 1;">
        <button type="button" onclick="this.parentElement.remove()" style="background:#ff4d4d; color:white; border:none; padding: 5px 10px; cursor:pointer; border-radius:4px;">X</button>
    `;
    container.appendChild(div);
}
</script>
    </main>

</body>
</html>