<?php
class Classmate {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Get all classmates
    public function getAll() {
        try {
            $stmt = $this->pdo->query("SELECT * FROM classmates ORDER BY id DESC");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception("Error retrieving classmates: " . $e->getMessage());
        }
    }

    // Get one classmate by ID
    public function getById($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM classmates WHERE id = :id");
            $stmt->execute([':id' => $id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception("Error retrieving classmate: " . $e->getMessage());
        }
    }

    // Add new classmate
    public function create($nom, $prenom, $age, $email, $finale_note, $photo_url = null) {
        try {
            $stmt = $this->pdo->prepare(
                "INSERT INTO classmates (nom, prenom, age, email, finale_note, photo_url)
                 VALUES (:nom, :prenom, :age, :email, :finale_note, :photo_url)"
            );
            $stmt->execute([
                ':nom' => $nom,
                ':prenom' => $prenom,
                ':age' => $age,
                ':email' => $email,
                ':finale_note' => $finale_note,
                ':photo_url' => $photo_url
            ]);
            
            $id = $this->pdo->lastInsertId();
            return [
                'id' => $id,
                'nom' => $nom,
                'prenom' => $prenom,
                'age' => $age,
                'email' => $email,
                'finale_note' => $finale_note,
                'photo_url' => $photo_url,
                'message' => 'Classmate added successfully'
            ];
        } catch (PDOException $e) {
            throw new Exception("Error creating classmate: " . $e->getMessage());
        }
    }

    // Update classmate
    public function update($id, $nom, $prenom, $age, $email, $finale_note, $photo_url = null) {
        try {
            $checkStmt = $this->pdo->prepare("SELECT id FROM classmates WHERE id = :id");
            $checkStmt->execute([':id' => $id]);
            if (!$checkStmt->fetch()) {
                throw new Exception("Classmate not found");
            }

            $stmt = $this->pdo->prepare(
                "UPDATE classmates 
                 SET nom=:nom, prenom=:prenom, age=:age, email=:email, finale_note=:finale_note, photo_url=:photo_url 
                 WHERE id=:id"
            );
            $stmt->execute([
                ':nom' => $nom,
                ':prenom' => $prenom,
                ':age' => $age,
                ':email' => $email,
                ':finale_note' => $finale_note,
                ':photo_url' => $photo_url,
                ':id' => $id
            ]);
            
            return [
                'id' => $id,
                'nom' => $nom,
                'prenom' => $prenom,
                'age' => $age,
                'email' => $email,
                'finale_note' => $finale_note,
                'photo_url' => $photo_url,
                'message' => 'Classmate updated successfully'
            ];
        } catch (PDOException $e) {
            throw new Exception("Error updating classmate: " . $e->getMessage());
        }
    }

    // Delete classmate
    public function delete($id) {
        try {
            $checkStmt = $this->pdo->prepare("SELECT id FROM classmates WHERE id = :id");
            $checkStmt->execute([':id' => $id]);
            if (!$checkStmt->fetch()) {
                throw new Exception("Classmate not found");
            }

            $stmt = $this->pdo->prepare("DELETE FROM classmates WHERE id=:id");
            $stmt->execute([':id' => $id]);
            
            return ['id' => $id, 'message' => 'Classmate deleted successfully'];
        } catch (PDOException $e) {
            throw new Exception("Error deleting classmate: " . $e->getMessage());
        }
    }
}
