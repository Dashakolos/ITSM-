<?php
require_once 'incidents-storage.php';
header('Content-Type: application/json; charset=utf-8');

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (empty($input['title'])) {
        throw new Exception("Заголовок обязателен");
    }
    if (empty($input['assignee_id'])) {
        throw new Exception("Исполнитель обязателен");
    }
    
    $storage = new IncidentsStorage();
    $incident = $storage->create([
        'title' => $input['title'],
        'description' => $input['description'] ?? '',
        'assignee_id' => (int)$input['assignee_id'],
        'priority' => $input['priority'] ?? 'medium'
    ]);
    
    echo json_encode([
        'success' => true,
        'incident' => $incident,
        'message' => 'Инцидент создан!'
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>