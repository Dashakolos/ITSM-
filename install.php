<?php
/**
 * Обработчик установки приложения из Битрикс24
 * Возвращает только JSON-ответ
 */

header('Content-Type: application/json; charset=utf-8');

try {
    // Получаем данные от Битрикс24
    $authId = $_POST['AUTH_ID'] ?? '';
    
    if (!$authId) {
        throw new Exception('AUTH_ID не получен');
    }
    
    // Извлекаем домен (из referer или по умолчанию)
    $domain = 'b24-2xwrpn.bitrix24.ru';
    
    if (isset($_SERVER['HTTP_REFERER'])) {
        if (preg_match('#https?://([^/]+)#', $_SERVER['HTTP_REFERER'], $m)) {
            $domain = $m[1];
        }
    }
    
    // Готовим токены
    $tokens = [
        'domain' => $domain,
        'access_token' => $authId,
        'refresh_token' => $_POST['REFRESH_ID'] ?? '',
        'member_id' => $_POST['member_id'] ?? '',
        'installed_at' => date('c')
    ];
    
    // Создаём папку config, если нет
    $configDir = __DIR__ . '/config';
    if (!is_dir($configDir)) {
        mkdir($configDir, 0755, true);
    }
    
    // Сохраняем токены
    if (!file_put_contents($configDir . '/tokens.json', json_encode($tokens, JSON_UNESCAPED_UNICODE))) {
        throw new Exception('Не удалось сохранить токены');
    }
    
    // Успешный ответ
    echo json_encode(['success' => true]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>