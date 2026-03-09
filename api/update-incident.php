<?php
require_once 'incidents-storage.php';
header('Content-Type: application/json; charset=utf-8');

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (empty($input['id'])) {
        throw new Exception("ID инцидента обязателен");
    }
    
    $storage = new IncidentsStorage();
    $updated = $storage->update($input['id'], $input);
    
    if ($updated) {
        echo json_encode([
            'success' => true,
            'incident' => $updated,
            'message' => 'Инцидент обновлён!'
        ]);
    } else {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'error' => 'Инцидент не найден'
        ]);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>