<?php

require_once __DIR__ . '/../config/database.php';

class Avaliacao {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->conectar();
    }

    public function salvar($usuario_id, $respostas, $total, $classificacao) {
        $sql = "INSERT INTO avaliacoes_pentaculo 
                (usuario_id, a, b, c, d, e, f, g, h, i, j, k, l, m, n, o, pontuacao_total, classificacao) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "iiiiiiiiiiiiiiiiis",
            $usuario_id,
            $respostas['a'], $respostas['b'], $respostas['c'],
            $respostas['d'], $respostas['e'], $respostas['f'],
            $respostas['g'], $respostas['h'], $respostas['i'],
            $respostas['j'], $respostas['k'], $respostas['l'],
            $respostas['m'], $respostas['n'], $respostas['o'],
            $total,
            $classificacao
        );
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return false;
    }

    public function buscarPorId($id, $usuario_id) {
        $stmt = $this->conn->prepare("SELECT * FROM avaliacoes_pentaculo WHERE id = ? AND usuario_id = ? LIMIT 1");
        $stmt->bind_param("ii", $id, $usuario_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function listarPorUsuario($usuario_id) {
        $stmt = $this->conn->prepare("SELECT * FROM avaliacoes_pentaculo WHERE usuario_id = ? ORDER BY data_avaliacao DESC, id DESC");
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function excluir($id, $usuario_id) {
        $stmt = $this->conn->prepare("DELETE FROM avaliacoes_pentaculo WHERE id = ? AND usuario_id = ?");
        $stmt->bind_param("ii", $id, $usuario_id);
        return $stmt->execute();
    }
}
?>
