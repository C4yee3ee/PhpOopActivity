<?php

require_once "config/Database.php";

class Student
{

    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function all()
    {
        $sql = "SELECT * FROM students ORDER BY id DESC";
        return $this->conn->query($sql);
    }

    public function find($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM students WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO students (student_no,fullname,year_level,section,email)
             VALUES (?,?,?,?,?)"
        );

        $stmt->execute([
            $data['student_no'],
            $data['fullname'],
            $data['year_level'],
            $data['section'],
            $data['email']
        ]);
    }

    public function update($id, $data)
    {

        $stmt = $this->conn->prepare(
            "UPDATE students
             SET student_no=?, fullname=?, year_level=?, section=?, email=?
             WHERE id=?"
        );

        $stmt->execute([
            $data['student_no'],
            $data['fullname'],
            $data['year_level'],
            $data['section'],
            $data['email'],
            $id
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM students WHERE id=?");
        $stmt->execute([$id]);
    }
}
