<?php
require_once 'incidents-storage.php';
header('Content-Type: application/json; charset=utf-8');

try {
    $storage = new IncidentsStorage();
    $incidents = $storage->getAll();
    
    // Сортируем по дате создания (новые сверху)
    usort($incidents, function($a, $b) {
        return strtotime($b['created_at']) - strtotime($a['created_at']);
    });
    
    echo json_encode([
        'success' => true,
        'incidents' => array_values($incidents)
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>