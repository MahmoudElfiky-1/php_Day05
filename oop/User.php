<?php
require_once 'Database.php';

class User
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = Database::getInstance()->getConnection();
    }

    // ===== REGISTER (CREATE) =====
    public function register(
        string $name,
        string $email,
        string $password
    ): array {

        if (empty($name) || empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'All fields are required'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email format'];
        }

        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'Password must be at least 6 characters'];
        }

        // Check email exists
        $check = $this->conn->prepare(
            "SELECT id FROM students WHERE email = :email"
        );
        $check->execute([':email' => $email]);

        if ($check->rowCount() > 0) {
            return ['success' => false, 'message' => 'Email already registered'];
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Prepared Statement ✅
        $stmt = $this->conn->prepare(
            "INSERT INTO students (name, email, password) 
             VALUES (:name, :email, :password)"
        );
        $stmt->execute([
            ':name'     => $name,
            ':email'    => $email,
            ':password' => $hashedPassword
        ]);

        if ($stmt->rowCount() > 0) {
            return ['success' => true, 'message' => 'Registered successfully'];
        }

        return ['success' => false, 'message' => 'Registration failed'];
    }

    // ===== LOGIN =====
    public function login(string $email, string $password): array
    {
        if (empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'All fields are required'];
        }

        // Prepared Statement ✅
        $stmt = $this->conn->prepare(
            "SELECT * FROM students WHERE email = :email"
        );
        $stmt->execute([':email' => $email]);
        $student = $stmt->fetch();

        if ($student && password_verify($password, $student['password'])) {
            return [
                'success' => true,
                'message' => 'Login successful',
                'student' => $student
            ];
        }

        return ['success' => false, 'message' => 'Invalid email or password'];
    }

    // ===== UPDATE =====
    public function update(
        int $id,
        string $name,
        string $email
    ): array {

        if (empty($name) || empty($email)) {
            return ['success' => false, 'message' => 'All fields are required'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email format'];
        }

        // Check email not used by another student
        $check = $this->conn->prepare(
            "SELECT id FROM students WHERE email = :email AND id != :id"
        );
        $check->execute([':email' => $email, ':id' => $id]);

        if ($check->rowCount() > 0) {
            return ['success' => false, 'message' => 'Email already in use'];
        }

        // Prepared Statement ✅
        $stmt = $this->conn->prepare(
            "UPDATE students 
             SET name  = :name,
                 email = :email 
             WHERE id  = :id"
        );
        $stmt->execute([
            ':name'  => $name,
            ':email' => $email,
            ':id'    => $id
        ]);

        return ['success' => true, 'message' => 'Student updated successfully'];
    }

    // ===== DELETE =====
    public function delete(int $id): array
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM students WHERE id = :id"
        );
        $stmt->execute([':id' => $id]);

        if ($stmt->rowCount() > 0) {
            return ['success' => true, 'message' => 'Student deleted successfully'];
        }

        return ['success' => false, 'message' => 'Student not found'];
    }

    // ===== GET ALL =====
    public function getAllStudents(): array
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM students ORDER BY id ASC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // ===== GET BY ID =====
    public function getStudentById(int $id): ?array
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM students WHERE id = :id"
        );
        $stmt->execute([':id' => $id]);
        $student = $stmt->fetch();
        return $student ?: null;
    }
}
?>