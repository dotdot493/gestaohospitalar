<?php
require_once 'config.php';
require_once 'database.php';

// Processar formulário de agendamento
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $paciente_id = $_POST['paciente'];
    $medicamento_id = $_POST['medicamento'];
    $dose = $_POST['dose'];
    $horario = $_POST['horario'];
    $data = $_POST['data'];
    
    $stmt = $conn->prepare("INSERT INTO administracao (paciente_id, medicamento_id, dose, horario, data) VALUES (?, ?, ?, ?, ?)");
    if ($stmt->execute([$paciente_id, $medicamento_id, $dose, $horario, $data])) {
        flash('Medicação agendada com sucesso!', 'success');
    } else {
        flash('Erro ao agendar medicação.', 'error');
    }
}

// Buscar pacientes e medicamentos
$pacientes = $conn->query("SELECT * FROM pacientes")->fetchAll(PDO::FETCH_ASSOC);
$medicamentos = $conn->query("SELECT * FROM medicamentos")->fetchAll(PDO::FETCH_ASSOC);

// Buscar administrações agendadas
$stmt = $conn->query("
    SELECT a.id, p.nome as paciente_nome, m.nome as medicamento_nome, a.dose, a.horario, a.data, a.administrado
    FROM administracao a
    JOIN pacientes p ON a.paciente_id = p.id
    JOIN medicamentos m ON a.medicamento_id = m.id
    ORDER BY a.data, a.horario
");
$administracoes = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'templates/header.php';
?>

<h2>Administrar Medicamentos</h2>

<div class="form-container">
    <h3>Agendar Administração de Medicamento</h3>
    <form method="POST">
        <select name="paciente" required>
            <option value="">Selecione um paciente</option>
            <?php foreach ($pacientes as $paciente): ?>
            <option value="<?php echo $paciente['id']; ?>">
                <?php echo htmlspecialchars($paciente['nome'] . ' (Quarto: ' . $paciente['quarto'] . ')'); ?>
            </option>
            <?php endforeach; ?>
        </select>
        
        <select name="medicamento" required>
            <option value="">Selecione um medicamento</option>
            <?php foreach ($medicamentos as $medicamento): ?>
            <option value="<?php echo $medicamento['id']; ?>">
                <?php echo htmlspecialchars($medicamento['nome']); ?>
            </option>
            <?php endforeach; ?>
        </select>
        
        <input type="text" name="dose" placeholder="Dose (ex: 500mg)" required>
        <input type="time" name="horario" required>
        <input type="date" name="data" value="<?php echo date('Y-m-d'); ?>" required>
        
        <button type="submit">Agendar Administração</button>
    </form>
</div>

<div class="table-container">
    <h3>Medicações Agendadas</h3>
    <table>
        <thead>
            <tr>
                <th>Paciente</th>
                <th>Medicamento</th>
                <th>Dose</th>
                <th>Data</th>
                <th>Horário</th>
                <th>Status</th>
                <th>Ação</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($administracoes as $adm): ?>
            <tr>
                <td><?php echo htmlspecialchars($adm['paciente_nome']); ?></td>
                <td><?php echo htmlspecialchars($adm['medicamento_nome']); ?></td>
                <td><?php echo htmlspecialchars($adm['dose']); ?></td>
                <td><?php echo htmlspecialchars($adm['data']); ?></td>
                <td><?php echo htmlspecialchars($adm['horario']); ?></td>
                <td>
                    <?php if ($adm['administrado']): ?>
                    <span class="status-admin">Administrado</span>
                    <?php else: ?>
                    <span class="status-pendente">Pendente</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if (!$adm['administrado']): ?>
                    <a href="marcar_administrado.php?id=<?php echo $adm['id']; ?>" class="btn-admin">
                        Marcar como administrado
                    </a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'templates/footer.php'; ?>