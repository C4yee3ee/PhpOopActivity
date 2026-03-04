<?php

require_once "config/database.php";

class Subject
{

    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function all()
    {
        return $this->conn->query("SELECT * FROM subjects ORDER BY id DESC");
    }

    public function find($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM subjects WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO subjects (code,title,units) VALUES (?,?,?)"
        );

        $stmt->execute([
            $data['code'],
            $data['title'],
            $data['units']
        ]);
    }

    public function update($id, $data)
    {

        $stmt = $this->conn->prepare(
            "UPDATE subjects SET code=?, title=?, units=? WHERE id=?"
        );

        $stmt->execute([
            $data['code'],
            $data['title'],
            $data['units'],
            $id
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM subjects WHERE id=?");
        $stmt->execute([$id]);
    }
}
