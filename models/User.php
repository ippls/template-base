<?php
// models/User.php - Model de usuário com CRUD completo

class User {
    private $db;

    public function __construct() {
        $this->db = getConnection();
    }

    // ✅ CREATE - Criar novo usuário
    public function create($data) {
        $stmt = $this->db->prepare(
            "INSERT INTO users (name, email, created_at) VALUES (?, ?, NOW())"
        );
        return $stmt->execute([
            htmlspecialchars($data['name'] ?? ''),
            htmlspecialchars($data['email'] ?? '')
        ]);
    }

    // ✅ READ - Buscar todos os usuários
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM users ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ READ - Buscar usuário por ID
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ✅ UPDATE - Atualizar usuário
    public function update($id, $data) {
        $stmt = $this->db->prepare(
            "UPDATE users SET name = ?, email = ? WHERE id = ?"
        );
        return $stmt->execute([
            htmlspecialchars($data['name'] ?? ''),
            htmlspecialchars($data['email'] ?? ''),
            $id
        ]);
    }

    // ✅ DELETE - Deletar usuário
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // ✅ Validação de email único
    public function emailExists($email, $excludeId = null) {
        $sql = "SELECT COUNT(*) FROM users WHERE email = ?";
        $params = [$email];

        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }
}