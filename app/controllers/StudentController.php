<?php
require_once __DIR__ . '/../models/Student.php';

class StudentController
{
    private Student $students;

    public function __construct(PDO $db)
    {
        $this->students = new Student($db);
    }

    public function index(): void
    {
        $students = $this->students->all();
        require __DIR__ . '/../views/students/index.php';
    }

    public function create(): void
    {
        $student = ['name' => '', 'email' => '', 'phone' => '', 'course' => ''];
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->validatedData();
            $errors = $data['errors'];
            if (!$errors) {
                $this->students->create($data['values']);
                header('Location: index.php?success=added');
                exit;
            }
            $student = array_merge($student, $data['values']);
        }

        $pageTitle = 'Add Student';
        require __DIR__ . '/../views/students/form.php';
    }

    public function edit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $student = $id ? $this->students->find($id) : null;
        if (!$student) {
            http_response_code(404);
            exit('Student not found.');
        }

        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->validatedData();
            $errors = $data['errors'];
            if (!$errors) {
                $this->students->update((int)$id, $data['values']);
                header('Location: index.php?success=updated');
                exit;
            }
            $student = array_merge($student, $data['values']);
        }

        $pageTitle = 'Edit Student';
        require __DIR__ . '/../views/students/form.php';
    }

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed.');
        }
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $this->students->delete((int)$id);
        }
        header('Location: index.php?success=deleted');
        exit;
    }

    private function validatedData(): array
    {
        $values = [
            'name' => trim($_POST['name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'course' => trim($_POST['course'] ?? ''),
        ];
        $errors = [];
        if ($values['name'] === '') $errors[] = 'Name is required.';
        if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
        if ($values['course'] === '') $errors[] = 'Course is required.';
        return ['values' => $values, 'errors' => $errors];
    }
}
