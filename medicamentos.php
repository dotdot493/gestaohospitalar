<?php
require_once 'config.php';
require_once 'database.php';

// Processar formulário de adição de medicamento
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $quantidade = $_POST['quantidade'];
    
    $stmt = $conn->prepare("INSERT INTO medicamentos (nome, descricao, quantidade) VALUES (?, ?, ?)");
    if ($stmt->execute([$nome, $descricao, $quantidade])) {
        flash('Medicamento adicionado com sucesso!', 'success');
    } else {
        flash('Erro ao adicionar medicamento.', 'error');
    }
}

// Buscar todos os medicamentos
$stmt = $conn->query("SELECT * FROM medicamentos");
$medicamentos = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'templates/header.php';
?>

<h2>Gerenciar Medicamentos</h2>

<div class="form-container">
    <h3>Adicionar Novo Medicamento</h3>
    <form method="POST">
        <input type="text" name="nome" placeholder="Nome do medicamento" required>
        <input type="text" name="descricao" placeholder="Descrição">
        <input type="number" name="quantidade" placeholder="Quantidade em estoque" required>
        <button type="submit">Adicionar Medicamento</button>
    </form>
</div>

<div class="table-container">
    <h3>Medicamentos Cadastrados</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Quantidade</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($medicamentos as $medicamento): ?>
            <tr>
                <td><?php echo htmlspecialchars($medicamento['id']); ?></td>
                <td><?php echo htmlspecialchars($medicamento['nome']); ?></td>
                <td><?php echo htmlspecialchars($medicamento['descricao']); ?></td>
                <td><?php echo htmlspecialchars($medicamento['quantidade']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'templates/footer.php'; ?>