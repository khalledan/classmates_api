<?php
require_once 'models/Classmate.php';
require_once 'responses/jsonResponse.php';

class ClassmateController {
    private $model;

    public function __construct($pdo) {
        $this->model = new Classmate($pdo);
    }

    public function handleRequest($method, $id = null, $data = null) {
        try {
            switch ($method) {
                case 'GET':
                    if ($id) {
                        $classmate = $this->model->getById($id);
                        if ($classmate) {
                            JsonResponse::send($classmate, 200);
                        } else {
                            JsonResponse::send(["error" => "Classmate not found"], 404);
                        }
                    } else {
                        JsonResponse::send($this->model->getAll(), 200);
                    }
                    break;

                case 'POST':
                    $error = $this->validate($data);
                    if ($error) {
                        JsonResponse::send(["error" => $error], 400);
                        return;
                    }
                    $photo_url = $data['photo_url'] ?? null;
                    $result = $this->model->create(
                        $data['nom'], $data['prenom'], $data['age'], $data['email'], $data['finale_note'], $photo_url
                    );
                    JsonResponse::send($result, 201);
                    break;

                case 'PUT':
                    if (!$id) {
                        JsonResponse::send(["error" => "ID required for update"], 400);
                        return;
                    }
                    $error = $this->validate($data);
                    if ($error) {
                        JsonResponse::send(["error" => $error], 400);
                        return;
                    }
                    $photo_url = $data['photo_url'] ?? null;
                    $result = $this->model->update(
                        $id, $data['nom'], $data['prenom'], $data['age'], $data['email'], $data['finale_note'], $photo_url
                    );
                    JsonResponse::send($result, 200);
                    break;

                case 'DELETE':
                    if (!$id) {
                        JsonResponse::send(["error" => "ID required for delete"], 400);
                        return;
                    }
                    $result = $this->model->delete($id);
                    JsonResponse::send($result, 200);
                    break;

                default:
                    JsonResponse::send(["error" => "Unsupported request method"], 405);
            }
        } catch (Exception $e) {
            JsonResponse::send(["error" => $e->getMessage()], 500);
        }
    }

    private function validate($data) {
        if (!is_array($data)) {
            return "Invalid request data";
        }
        if (empty($data['nom']) || !is_string($data['nom'])) {
            return "Nom is required and must be a string";
        }
        if (empty($data['prenom']) || !is_string($data['prenom'])) {
            return "Prénom is required and must be a string";
        }
        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return "Invalid email format";
        }
        if (!isset($data['age']) || !is_numeric($data['age']) || $data['age'] < 15 || $data['age'] > 40) {
            return "Age must be a number between 15 and 40";
        }
        if (!isset($data['finale_note']) || !is_numeric($data['finale_note']) || $data['finale_note'] < 0 || $data['finale_note'] > 20) {
            return "Finale note must be a number between 0 and 20";
        }
        return null;
    }
}
