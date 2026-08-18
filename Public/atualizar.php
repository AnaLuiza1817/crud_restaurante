<?php
require_once '../infra/conexao.php';

$conn = Conexao::getInstance()->getConnection();
$message = '';
$messageType = '';
$pratos = [];

try {
    $query = "SELECT p.*, u.nome as usuario_nome, u.email as usuario_email 
              FROM pratos p 
              JOIN usuarios u ON p.usuario_id = u.id 
              ORDER BY p.data_cadastro DESC";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $pratos = $stmt->fetchAll();
} catch(PDOException $e) {
    $message = 'Erro ao carregar pratos: ' . $e->getMessage();
    $messageType = 'danger';
}

if (isset($_GET['message'])) {
    $message = $_GET['message'];
    $messageType = isset($_GET['type']) ? $_GET['type'] : 'success';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar/Atualizar - Sistema Restaurante</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>
    <header>
        <div class="header-content">
            <h1>Sistema de Gerenciamento de Restaurante</h1>
            <nav>
                <a href="../index.php">Inicio</a>
                <a href="cadastrar.php?tipo=usuario">Cadastrar Usuario</a>
                <a href="cadastrar.php?tipo=prato">Cadastrar Prato</a>
                <a href="atualizar.php">Listar/Atualizar</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <h2>Lista de Pratos</h2>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <?php if (count($pratos) > 0): ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>Descricao</th>
                                <th>Preco</th>
                                <th>Categoria</th>
                                <th>Cadastrado por</th>
                                <th>Data</th>
                                <th>Acoes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pratos as $prato): ?>
                                <tr>
                                    <td><?php echo $prato['id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($prato['nome']); ?></strong></td>
                                    <td><?php echo htmlspecialchars(substr($prato['descricao'], 0, 50)) . (strlen($prato['descricao']) > 50 ? '...' : ''); ?></td>
                                    <td><strong>R$ <?php echo number_format($prato['preco'], 2, ',', '.'); ?></strong></td>
                                    <td><span class="categoria-badge"><?php echo htmlspecialchars($prato['categoria']); ?></span></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($prato['usuario_nome']); ?></strong><br>
                                        <small style="color: #718096;"><?php echo htmlspecialchars($prato['usuario_email']); ?></small>
                                    </td>
                                    <td><small><?php echo date('d/m/Y H:i', strtotime($prato['data_cadastro'])); ?></small></td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="editar.php?id=<?php echo $prato['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                                            <a href="excluir.php?id=<?php echo $prato['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja excluir este prato?');">Excluir</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <p style="margin-top: 1rem; color: #718096;">
                    Total de pratos: <strong><?php echo count($pratos); ?></strong>
                </p>
            <?php else: ?>
                <div class="alert alert-info">
                    Nenhum prato cadastrado ainda. 
                    <a href="cadastrar.php?tipo=prato" style="color: #667eea; font-weight: 600;">Cadastre o primeiro prato</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <p>&copy; <?php echo date('Y'); ?> Sistema de Gerenciamento de Restaurante</p>
            <p>Desenvolvido para o Desafio</p>
        </div>
    </footer>
</body>
</html>