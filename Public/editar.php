<?php
require_once '../infra/conexao.php';

$conn = Conexao::getInstance()->getConnection();
$message = '';
$messageType = '';
$prato = null;
$usuarios = [];

try {
    $query = "SELECT id, nome FROM usuarios ORDER BY nome";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $usuarios = $stmt->fetchAll();
    
    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);
        
        $query = "SELECT * FROM pratos WHERE id = :id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $prato = $stmt->fetch();
        
        if (!$prato) {
            header('Location: atualizar.php?message=Prato nao encontrado!&type=danger');
            exit;
        }
    } else {
        header('Location: atualizar.php');
        exit;
    }
} catch(PDOException $e) {
    $message = 'Erro ao carregar dados: ' . $e->getMessage();
    $messageType = 'danger';
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $nome = trim($_POST['nome']);
    $descricao = trim($_POST['descricao']);
    $preco = floatval($_POST['preco']);
    $categoria = trim($_POST['categoria']);
    $usuario_id = intval($_POST['usuario_id']);
    
    if (empty($nome) || empty($descricao) || empty($preco) || empty($categoria) || empty($usuario_id)) {
        $message = 'Todos os campos sao obrigatorios!';
        $messageType = 'danger';
    } elseif ($preco <= 0) {
        $message = 'O preco deve ser maior que zero!';
        $messageType = 'danger';
    } else {
        try {
            $query = "UPDATE pratos 
                      SET nome = :nome, descricao = :descricao, preco = :preco, 
                          categoria = :categoria, usuario_id = :usuario_id 
                      WHERE id = :id";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':descricao', $descricao);
            $stmt->bindParam(':preco', $preco);
            $stmt->bindParam(':categoria', $categoria);
            $stmt->bindParam(':usuario_id', $usuario_id);
            
            if ($stmt->execute()) {
                $message = 'Prato atualizado com sucesso!';
                $messageType = 'success';
                
                $query = "SELECT * FROM pratos WHERE id = :id";
                $stmt = $conn->prepare($query);
                $stmt->bindParam(':id', $id);
                $stmt->execute();
                $prato = $stmt->fetch();
            }
        } catch(PDOException $e) {
            $message = 'Erro ao atualizar prato: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Prato - Sistema Restaurante</title>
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
            <h2>Editar Prato</h2>

            <div class="form-container">
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $messageType; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($prato): ?>
                    <form method="POST">
                        <input type="hidden" name="id" value="<?php echo $prato['id']; ?>">
                        
                        <div class="form-group">
                            <label for="nome">Nome do Prato:</label>
                            <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($prato['nome']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="descricao">Descricao:</label>
                            <textarea id="descricao" name="descricao" required><?php echo htmlspecialchars($prato['descricao']); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="preco">Preco (R$):</label>
                            <input type="number" id="preco" name="preco" step="0.01" min="0.01" value="<?php echo $prato['preco']; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="categoria">Categoria:</label>
                            <select id="categoria" name="categoria" required>
                                <option value="">Selecione uma categoria...</option>
                                <option value="Entrada" <?php echo $prato['categoria'] == 'Entrada' ? 'selected' : ''; ?>>Entrada</option>
                                <option value="Principal" <?php echo $prato['categoria'] == 'Principal' ? 'selected' : ''; ?>>Principal</option>
                                <option value="Sobremesa" <?php echo $prato['categoria'] == 'Sobremesa' ? 'selected' : ''; ?>>Sobremesa</option>
                                <option value="Bebida" <?php echo $prato['categoria'] == 'Bebida' ? 'selected' : ''; ?>>Bebida</option>
                                <option value="Pizza" <?php echo $prato['categoria'] == 'Pizza' ? 'selected' : ''; ?>>Pizza</option>
                                <option value="Salada" <?php echo $prato['categoria'] == 'Salada' ? 'selected' : ''; ?>>Salada</option>
                                <option value="Sopa" <?php echo $prato['categoria'] == 'Sopa' ? 'selected' : ''; ?>>Sopa</option>
                                <option value="Massas" <?php echo $prato['categoria'] == 'Massas' ? 'selected' : ''; ?>>Massas</option>
                                <option value="Frutos do Mar" <?php echo $prato['categoria'] == 'Frutos do Mar' ? 'selected' : ''; ?>>Frutos do Mar</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="usuario_id">Usuario Responsavel:</label>
                            <select id="usuario_id" name="usuario_id" required>
                                <?php foreach ($usuarios as $usuario): ?>
                                    <option value="<?php echo $usuario['id']; ?>" <?php echo $usuario['id'] == $prato['usuario_id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($usuario['nome']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                            <button type="submit">Atualizar Prato</button>
                            <a href="atualizar.php" class="btn btn-secondary">Voltar</a>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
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