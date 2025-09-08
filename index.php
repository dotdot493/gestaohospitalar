<?php
require_once 'config.php';
require_once 'database.php';

// Obter estatísticas
$stmt = $conn->query("SELECT COUNT(*) FROM pacientes");
$pacientes_count = $stmt->fetchColumn();

$stmt = $conn->query("SELECT COUNT(*) FROM medicamentos");
$medicamentos_count = $stmt->fetchColumn();

$stmt = $conn->query("SELECT COUNT(*) FROM administracao WHERE administrado = 0");
$administracoes_pendentes = $stmt->fetchColumn();

include 'templates/header.php';
?>

<div class="dashboard">
    <h2>Bem-vindo ao Sistema de Gerenciamento de Medicamentos</h2>
    <div class="stats">
        <div class="stat-card">
            <h3>Pacientes Ativos</h3>
            <p><?php echo $pacientes_count; ?></p>
        </div>
        <div class="stat-card">
            <h3>Medicamentos Cadastrados</h3>
            <p><?php echo $medicamentos_count; ?></p>
        </div>
        <div class="stat-card">
            <h3>Medicações Pendentes</h3>
            <p><?php echo $administracoes_pendentes; ?></p>
        </div>
    </div>
</div>

<?php include 'templates/footer.php'; ?>