<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Brasileirão - Gerenciamento</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <div class="logo">TIMES DO BRASILEIRÃO 2026</div>
        <div class="menu">
            <a href="index.php">INÍCIO</a>
            <a href="#">DESTAQUES</a>
            <a href="#">CALENDÁRIO</a>
            <a href="index.php?action=criar" class="active">CADASTRO</a>
            <a href="#">TIMES</a>
            <a href="#">INGRESSOS</a>
        </div>
    </nav>

    <header class="hero">
        <h1>O MAIOR CAMPEONATO DO BRASIL</h1>
        <p>Acompanhe cada rodada, cada gol e cada emoção do Brasileirão 2026. A elite do futebol nacional em um único lugar.</p>
    </header>

    <main class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 class="section-title">Gerenciamento de Times</h2>
            <a href="index.php?action=criar" class="btn">+ Novo Cadastro</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome do Clube</th>
                    <th>Grupo / Estado</th>
                    <th>Títulos</th>
                    <th>Administração</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($selecoes as $row): ?>
                <tr>
                    <td>#<?= htmlspecialchars($row['id']) ?></td>
                    <td style="font-weight: bold; color: var(--text-light);"><?= htmlspecialchars($row['nome']) ?></td>
                    <td><?= htmlspecialchars($row['grupo']) ?></td>
                    <td><?= htmlspecialchars($row['titulos']) ?> 🏆</td>
                    <td>
                        <a href="index.php?action=editar&id=<?= $row['id'] ?>" class="action-link">Editar</a>
                        <a href="index.php?action=excluir&id=<?= $row['id'] ?>" class="action-link delete" onclick="return confirm('Excluir este clube permanentemente?');">Excluir</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>

</body>
<footer class="footer">
    <div class="footer-content">
        <div class="footer-logo"></div>
        <p>&copy; 2026 Confederação Brasileira de Futebol - Todos os direitos reservados.</p>
        <div class="footer-links">
            <a href="#">Política de Privacidade</a>
            <a href="#">Termos de Uso</a>
            <a href="#">Contato</a>
        </div>
    </div>
</footer>
</html>