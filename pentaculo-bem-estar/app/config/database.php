<?php 

class Database {
    private $localhost = "localhost"; 
    private $username = "root"; 
    private $senha = ""; 
    private $banco = "login"; 

    public $conn = null; 

    public function conectar() {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->conn = new mysqli($this->localhost, $this->username, $this->senha, $this->banco);
            $this->conn->set_charset("utf8mb4");
        } catch (Exception $e) {
            die("Erro na conexão com o banco de dados: " . $e->getMessage());
        }

        return $this->conn; 
    }
}
?>
