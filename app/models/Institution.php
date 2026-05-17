<?php

class Institution
{
    private PDO $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function all() {
        $stmt = $this->db->query("SELECT * FROM institutions ORDER BY id_institution DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM institutions WHERE id_institution = ?");
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->db->prepare(
            "INSERT INTO institutions (name, address) VALUES (?, ?)"
        );

        $stmt->execute([
            $data["name"],
            $data["address"] ?? null
        ]);

        return $this->find($this->db->lastInsertId());
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare(
            "UPDATE institutions SET name = ?, address = ? WHERE id_institution = ?"
        );

        $stmt->execute([
            $data["name"],
            $data["address"] ?? null,
            $id
        ]);

        return $this->find($id);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM institutions WHERE id = ?");

        return $stmt->execute([$id]);
    }
}
?>