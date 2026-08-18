<?php
require_once '../infra/conexao.php';

$conn = Conexao::getInstance()->getConnection();
$message = '';
$messageType = '';
$tipo = isset($_GET['tipo']) ? $_GET['tipo'] : '';

if ($tipo == 'usuario' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    
    if (empty($nome) || empty($email)) {
        $message = 'Todos os campos sao obrigatorios!';
        $messageType = 'danger';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Por favor, insira um e-mail valido!';
        $messageType = 'danger';
    } else {
        try {
            $query = "INSERT INTO usuarios (nome, email) VALUES (:nome, :email)";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':email', $email);
            
            if ($stmt->execute()) {
                $message = 'Usuario cadastrado com sucesso!';
                $messageType = 'success';
            }
        } catch(PDOException $e) {
            if ($e->getCode() == 23000) {
                $message = 'Este e-mail ja esta cadastrado!';
                $messageType = 'danger';
            } else {
                $message = 'Erro ao cadastrar usuario: ' . $e->getMessage();
                $messageType = 'danger';
            }
        }
    }
}

if ($tipo == 'prato' && $_SERVER['REQUEST_METHOD'] == 'POST') {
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
            $query = "INSERT INTO pratos (nome, descricao, preco, categoria, usuario_id) 
                      VALUES (:nome, :descricao, :preco, :categoria, :usuario_id)";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':descricao', $descricao);
            $stmt->bindParam(':preco', $preco);
            $stmt->bindParam(':categoria', $categoria);
            $stmt->bindParam(':usuario_id', $usuario_id);
            
            if ($stmt->execute()) {
                $message = 'Prato cadastrado com sucesso!';
                $messageType = 'success';
            }
        } catch(PDOException $e) {
            $message = 'Erro ao cadastrar prato: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
}

$usuarios = [];
try {
    $query = "SELECT id, nome FROM usuarios ORDER BY nome";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $usuarios = $stmt->fetchAll();
} catch(PDOException $e) {
    $usuarios = [];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar - Sistema Restaurante</title>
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
            <h2><?php echo $tipo == 'usuario' ? 'Cadastrar Usuario' : 'Cadastrar Prato'; ?></h2>

            <div class="form-container">
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $messageType; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($tipo == 'usuario'): ?>
                <form method="POST">
                    <div class="form-group">
                        <label for="nome">Nome Completo:</label>
                        <input type="text" id="nome" name="nome" placeholder="Digite o nome completo" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">E-mail:</label>
                        <input type="email" id="email" name="email" placeholder="Digite o e-mail" required>
                    </div>
                    
                    <button type="submit">Cadastrar Usuario</button>
                    <a href="../index.php" class="btn btn-secondary" style="margin-left: 0.5rem;">Voltar</a>
                </form>
                <?php endif; ?>

                <?php if ($tipo == 'prato'): ?>
                <form method="POST">
                    <div class="form-group">
                        <label for="nome">Nome do Prato:</label>
                        <input type="text" id="nome" name="nome" placeholder="Ex: Feijoada Completa" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="descricao">Descricao:</label>
                        <textarea id="descricao" name="descricao" placeholder="Descreva o prato" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="preco">Preco (R$):</label>
                        <input type="number" id="preco" name="preco" step="0.01" min="0.01" placeholder="0.00" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="categoria">Categoria:</label>
                        <select id="categoria" name="categoria" required>
                            <option value="">Selecione uma categoria...</option>
                            <option value="Entrada">Entrada</option>
                            <option value="Principal">Principal</option>
                            <option value="Sobremesa">Sobremesa</option>
                            <option value="Bebida">Bebida</option>
                            <option value="Pizza">Pizza</option>
                            <option value="Salada">Salada</option>
                            <option value="Sopa">Sopa</option>
                            <option value="Massas">Massas</option>
                            <option value="Frutos do Mar">Frutos do Mar</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="usuario_id">Usuario Responsavel:</label>
                        <select id="usuario_id" name="usuario_id" required>
                            <option value="">Selecione um usuario...</option>
                            <?php foreach ($usuarios as $usuario): ?>
                                <option value="<?php echo $usuario['id']; ?>">
                                    <?php echo htmlspecialchars($usuario['nome']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <button type="submit">Cadastrar Prato</button>
                    <a href="../index.php" class="btn btn-secondary" style="margin-left: 0.5rem;">Voltar</a>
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