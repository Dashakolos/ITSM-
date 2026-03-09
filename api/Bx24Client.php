<?php
class Bx24Client {
    private $domain;
    private $accessToken;
    
    public function __construct($tokens) {
        $this->domain = $tokens['domain'];
        $this->accessToken = $tokens['access_token'];
    }
    
    public function call($method, $params = []) {
        // Пробуем РАЗНЫЕ форматы URL
        
        // Формат 1: С токеном в query string
        $url = "https://{$this->domain}/rest/{$method}";
        
        $queryParams = array_merge($params, [
            'auth' => $this->accessToken
        ]);
        
        $url .= '?' . http_build_query($queryParams);
        
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json'
            ]
        ]);
        
        $response = curl_exec($ch);
        $error = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($error) {
            throw new Exception("CURL error: $error");
        }
        
        $result = json_decode($response, true);
        
        // Обработка ошибок
        if ($httpCode === 401) {
            $errorMsg = isset($result['error_description']) ? $result['error_description'] : 'Токен недействителен';
            throw new Exception("HTTP 401: $errorMsg");
        }
        
        if (isset($result['error'])) {
            if ($result['error'] === 'insufficient_scope') {
                throw new Exception("НЕТ ПРАВ: {$result['error_description']}\n\nПроверьте, что в приложении выбраны права на 'Задачи (tasks)'");
            }
            throw new Exception("API error {$result['error']}: {$result['error_description']}");
        }
        
        if ($httpCode !== 200) {
            throw new Exception("HTTP $httpCode: " . ($result['error_description'] ?? 'Неизвестная ошибка'));
        }
        
        return $result['result'] ?? null;
    }
}
?>