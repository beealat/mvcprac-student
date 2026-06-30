<?php

class StudentController {
    private $studentModel;

    public function __construct($studentModel) {
        $this->studentModel = $studentModel;
    }

    public function getAllStudents() {
        return $this->studentModel->getAllStudents();
    }

    public function getStudentById($id) {
        return $this->studentModel->getStudentById($id);
    }

    public function createStudent($name, $course, $year) {
        return $this->studentModel->createStudent($name, $course, $year);
    }

    public function updateStudent($id, $name, $course, $year) {
        return $this->studentModel->updateStudent($id, $name, $course, $year);
    }

    public function deleteStudent($id) {
        return $this->studentModel->deleteStudent($id);
    }
}
