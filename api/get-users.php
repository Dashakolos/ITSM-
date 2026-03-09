<?php
require_once 'Bx24Client.php';
header('Content-Type: application/json; charset=utf-8');

try {
    $tokens = json_decode(file_get_contents(__DIR__.'/../config/tokens.json'), true);
    $bx24 = new Bx24Client($tokens);
    
    // Пробуем получить пользователей со всеми полями
    $users = $bx24->call('user.search', [
        'order' => ['NAME' => 'ASC'],
        'select' => ['ID', 'NAME', 'LAST_NAME', 'EMAIL', 'PERSONAL_PHONE', 'WORK_POSITION'],
        'limit' => 100
    ]);
    
    $users = array_map(function($user) {
        if (empty($user['NAME']) && empty($user['LAST_NAME'])) {
            $user['NAME'] = $user['EMAIL'] ?? $user['LOGIN'] ?? 'Пользователь';
            $user['LAST_NAME'] = '';
        }
        return $user;
    }, $users);
    
    echo json_encode([
        'success' => true,
        'users' => $users
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>