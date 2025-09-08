<?php
require_once 'config.php';

class Database {
    private $conn;
    
    public function __construct() {
        try {
            $this->conn = new PDO('sqlite:' . DB_NAME);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->init_db();
        } catch (PDOException $e) {
            die("Erro na conexão com o banco de dados: " . $e->getMessage());
        }
    }
    
    private function init_db() {
        $queries = [
            "CREATE TABLE IF NOT EXISTS pacientes (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                nome TEXT NOT NULL,
                quarto TEXT NOT NULL,
                diagnostico TEXT,
                data_internacao DATE
            )",
            
            "CREATE TABLE IF NOT EXISTS medicamentos (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                nome TEXT NOT NULL,
                descricao TEXT,
                quantidade INTEGER
            )",
            
            "CREATE TABLE IF NOT EXISTS administracao (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                paciente_id INTEGER,
                medicamento_id INTEGER,
                dose TEXT,
                horario TIME,
                data DATE,
                administrado BOOLEAN DEFAULT FALSE,
                FOREIGN KEY(paciente_id) REFERENCES pacientes(id),
                FOREIGN KEY(medicamento_id) REFERENCES medicamentos(id)
            )"
        ];
        
        foreach ($queries as $query) {
            $this->conn->exec($query);
        }
        
        // Inserir dados de exemplo
        $this->insert_sample_data();
    }
    
    private function insert_sample_data() {
        // Verificar se já existem dados
        $stmt = $this->conn->query("SELECT COUNT(*) FROM pacientes");
        if ($stmt->fetchColumn() == 0) {
            $sample_data = [
                "INSERT INTO pacientes (nome, quarto, diagnostico, data_internacao) VALUES 
                ('João Silva', '101', 'Pneumonia', date('now')),
                ('Maria Santos', '102', 'Fratura do fêmur', date('now'))",
                
                "INSERT INTO medicamentos (nome, descricao, quantidade) VALUES 
                ('Paracetamol', 'Analgésico e antitérmico', 100),
                ('Ibuprofeno', 'Anti-inflamatório', 50)",
                
                "INSERT INTO administracao (paciente_id, medicamento_id, dose, horario, data) VALUES 
                (1, 1, '500mg', '08:00', date('now')),
                (1, 2, '400mg', '12:00', date('now'))"
            ];
            
            foreach ($sample_data as $query) {
                $this->conn->exec($query);
            }
        }
    }
    
    public function get_connection() {
        return $this->conn;
    }
}

// Criar instância do banco de dados
$database = new Database();
$conn = $database->get_connection();
?>