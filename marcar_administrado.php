<?php
require_once 'config.php';
require_once 'database.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $stmt = $conn->prepare("UPDATE administracao SET administrado = 1 WHERE id = ?");
    if ($stmt->execute([$id])) {
        flash('Medicamento marcado como administrado!', 'success');
    } else {
        flash('Erro ao marcar medicamento como administrado.', 'error');
    }
}

header('Location: administrar.php');
exit();
?>