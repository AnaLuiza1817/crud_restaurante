<?php
require_once '../infra/conexao.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    try {
        $conn = Conexao::getInstance()->getConnection();
        
        $query = "DELETE FROM pratos WHERE id = :id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        if ($stmt->execute()) {
            header('Location: atualizar.php?message=Prato excluido com sucesso!&type=success');
        } else {
            header('Location: atualizar.php?message=Erro ao excluir prato!&type=danger');
        }
    } catch(PDOException $e) {
        header('Location: atualizar.php?message=Erro ao excluir prato: ' . $e->getMessage() . '&type=danger');
    }
} else {
    header('Location: atualizar.php');
}
exit;
?>