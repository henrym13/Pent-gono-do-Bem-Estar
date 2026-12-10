<?php 

require_once __DIR__ . '/../config/database.php'; 

class Usuario {
    private $conn; 

    public function __construct() {
        $db = new Database(); 
        $this->conn = $db->conectar(); 
    }

    public function buscarPorEmail($email) {
        $stmt = $this->conn->prepare("SELECT id, nome, email, senha FROM usuarios WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function cadastrar($nome, $email, $senha) {
        $hash = password_hash($senha, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nome, $email, $hash);
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return false;
    }
}
?>
