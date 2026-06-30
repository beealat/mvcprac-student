<?php

class Student {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAllStudents() {
        $query = "SELECT * FROM students";
        $result = $this->db->getConnection()->query($query);
        return $result->num_rows > 0 ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getStudentById($id) {
        $query = "SELECT * FROM students WHERE id = ?";
        $stmt = $this->db->getConnection()->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0 ? $result->fetch_assoc() : null;
    }

    public function createStudent($name, $course, $year) {
        $query = "INSERT INTO students (name, course, year) VALUES (?, ?, ?)";
        $stmt = $this->db->getConnection()->prepare($query);
        $stmt->bind_param("ssi", $name, $course, $year);
        return $stmt->execute();
    }

    public function updateStudent($id, $name, $course, $year) {
        $query = "UPDATE students SET name = ?, course = ?, year = ? WHERE id = ?";
        $stmt = $this->db->getConnection()->prepare($query);
        $stmt->bind_param("ssii", $name, $course, $year, $id);
        return $stmt->execute();
    }

    public function deleteStudent($id) {
        $query = "DELETE FROM students WHERE id = ?";
        $stmt = $this->db->getConnection()->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
