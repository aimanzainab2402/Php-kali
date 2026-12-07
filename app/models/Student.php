<?php
class Student
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function all(): array
    {
        $stmt = $this->db->query('SELECT * FROM students ORDER BY id DESC');
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM students WHERE id = ?');
        $stmt->execute([$id]);
        $student = $stmt->fetch();
        return $student ?: null;
    }

    public function create(array $data): bool
    {
        $sql = 'INSERT INTO students (name, email, phone, course) VALUES (?, ?, ?, ?)';
        return $this->db->prepare($sql)->execute([
            $data['name'], $data['email'], $data['phone'], $data['course']
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE students SET name = ?, email = ?, phone = ?, course = ? WHERE id = ?';
        return $this->db->prepare($sql)->execute([
            $data['name'], $data['email'], $data['phone'], $data['course'], $id
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM students WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
