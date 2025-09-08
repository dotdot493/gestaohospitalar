<?php
require_once 'config.php';
require_once 'database.php';

// Processar formulário de adição de paciente
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $quarto = $_POST['quarto'];
    $diagnostico = $_POST['diagnostico'];
    $data_internacao = date('Y-m-d');
    
    $stmt = $conn->prepare("INSERT INTO pacientes (nome, quarto, diagnostico, data_internacao) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$nome, $quarto, $diagnostico, $data_internacao])) {
        flash('Paciente adicionado com sucesso!', 'success');
    } else {
        flash('Erro ao adicionar paciente.', 'error');
    }
}

// Buscar todos os pacientes
$stmt = $conn->query("SELECT * FROM pacientes");
$pacientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'templates/header.php';
?>

<h2>Gerenciar Pacientes</h2>

<div class="form-container">
    <h3>Adicionar Novo Paciente</h3>
    <form method="POST">
        <input type="text" name="nome" placeholder="Nome do paciente" required>
        <input type="text" name="quarto" placeholder="Número do quarto" required>
        <input type="text" name="diagnostico" placeholder="Diagnóstico">
        <button type="submit">Adicionar Paciente</button>
    </form>
</div>

<div class="table-container">
    <h3>Pacientes Cadastrados</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Quarto</th>
                <th>Diagnóstico</th>
                <th>Data de Internação</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pacientes as $paciente): ?>
            <tr>
                <td><?php echo htmlspecialchars($paciente['id']); ?></td>
                <td><?php echo htmlspecialchars($paciente['nome']); ?></td>
                <td><?php echo htmlspecialchars($paciente['quarto']); ?></td>
                <td><?php echo htmlspecialchars($paciente['diagnostico']); ?></td>
                <td><?php echo htmlspecialchars($paciente['data_internacao']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'templates/footer.php'; ?>