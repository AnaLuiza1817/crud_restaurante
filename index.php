<?php
require_once 'infra/conexao.php';

$conn = Conexao::getInstance()->getConnection();

try {
    $stmt = $conn->query("SELECT COUNT(*) as total FROM usuarios");
    $totalUsuarios = $stmt->fetch()['total'];
    
    $stmt = $conn->query("SELECT COUNT(*) as total FROM pratos");
    $totalPratos = $stmt->fetch()['total'];
    
    $stmt = $conn->query("
        SELECT p.*, u.nome as usuario_nome 
        FROM pratos p 
        JOIN usuarios u ON p.usuario_id = u.id 
        ORDER BY p.data_cadastro DESC 
        LIMIT 5
    ");
    $ultimosPratos = $stmt->fetchAll();
} catch(PDOException $e) {
    $totalUsuarios = 0;
    $totalPratos = 0;
    $ultimosPratos = [];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gerenciamento de Restaurante</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
    <header>
        <div class="header-content">
            <h1>Sistema de Gerenciamento de Restaurante</h1>
            <nav>
                <a href="index.php">Inicio</a>
                <a href="Public/cadastrar.php?tipo=usuario">Cadastrar Usuario</a>
                <a href="Public/cadastrar.php?tipo=prato">Cadastrar Prato</a>
                <a href="Public/atualizar.php">Listar/Atualizar</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <h2>Dashboard</h2>

            <div class="card-grid">
                <div class="card">
                    <div class="card-icon">Usuarios</div>
                    <div class="card-number"><?php echo $totalUsuarios; ?></div>
                    <div class="card-label">Usuarios Cadastrados</div>
                    <a href="Public/cadastrar.php?tipo=usuario" class="btn">Cadastrar Usuario</a>
                </div>
                
                <div class="card">
                    <div class="card-icon">Pratos</div>
                    <div class="card-number"><?php echo $totalPratos; ?></div>
                    <div class="card-label">Pratos Cadastrados</div>
                    <a href="Public/cadastrar.php?tipo=prato" class="btn">Cadastrar Prato</a>
                </div>
                
                <div class="card">
                    <div class="card-icon">Gerenciar</div>
                    <div class="card-number">Listar</div>
                    <div class="card-label">Listar, Editar e Excluir</div>
                    <a href="Public/atualizar.php" class="btn">Gerenciar Pratos</a>
                </div>
            </div>

            <?php if (!empty($ultimosPratos)): ?>
            <div style="margin-top: 2rem;">
                <h3>Ultimos Pratos Cadastrados</h3>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Nome</th>
                                <th>Preco</th>
                                <th>Categoria</th>
                                <th>Cadastrado por</th>
                                <th>Data</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ultimosPratos as $prato): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($prato['nome']); ?></strong></td>
                                    <td><strong>R$ <?php echo number_format($prato['preco'], 2, ',', '.'); ?></strong></td>
                                    <td><span class="categoria-badge"><?php echo htmlspecialchars($prato['categoria']); ?></span></td>
                                    <td><?php echo htmlspecialchars($prato['usuario_nome']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($prato['data_cadastro'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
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