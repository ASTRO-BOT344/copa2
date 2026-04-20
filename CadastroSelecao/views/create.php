<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro - Brasileirão</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <div class="logo"> TIMES DO BRASILEIRÃO - 2026</div>
        <div class="menu">
            <a href="index.php">INÍCIO</a>
            <a href="index.php?action=criar" class="active">CADASTRO</a>
            <a href="index.php">TIMES</a>
        </div>
    </nav>

    <main class="container">
        <h2 class="section-title" style="text-align: center; border: none;">Cadastro de Nova Equipe</h2>
        
        <form action="index.php?action=salvar" method="POST">
    <label>Nome do Clube:</label>
    <input type="text" name="nome" placeholder="Digite o nome do time..." required>
    
    <label>Grupo / Chave (A-Z):</label>
    <input type="text" name="grupo" maxlength="1" placeholder="A" required>
    
    <label>Títulos Nacionais:</label>
    <input type="number" name="titulos" value="0">

    <hr style="margin: 20px 0; border: 0; border-top: 1px solid #ccc;">

    <h3>Jogadores</h3>
    <div id="lista-jogadores">
        <div class="jogador-input" style="display: flex; gap: 10px; margin-bottom: 10px;">
            <input type="text" name="jogadores[]" placeholder="Nome do jogador" style="flex: 3;">
            <input type="text" name="posicoes[]" placeholder="Posição" style="flex: 1;">
        </div>
    </div>
    
    <button type="button" onclick="addJogador()" class="btn btn-secondary" style="margin-bottom: 20px;">
        + Adicionar outro jogador
    </button>

    <div style="display: flex; gap: 10px; margin-top: 10px;">
        <button type="submit" class="btn" style="flex: 1;">Salvar Equipe e Jogadores</button>
        <a href="index.php" class="btn btn-secondary" style="text-align: center; flex: 1;">Cancelar</a>
    </div>
</form>

<script>
function addJogador() {
    const div = document.createElement('div');
    div.className = 'jogador-input';
    div.style.display = 'flex';
    div.style.gap = '10px';
    div.style.marginBottom = '10px';
    div.innerHTML = `
        <input type="text" name="jogadores[]" placeholder="Nome do jogador" style="flex: 3;">
        <input type="text" name="posicoes[]" placeholder="Posição" style="flex: 1;">
    `;
    document.getElementById('lista-jogadores').appendChild(div);
}
</script>
    </main>

</body>
</html>