<?php
class IncidentsStorage {
    private $storageFile;
    
    public function __construct() {
        $this->storageFile = __DIR__ . '/../data/incidents.json';
        
        $dataDir = dirname($this->storageFile);
        if (!is_dir($dataDir)) {
            mkdir($dataDir, 0777, true);
        }
        
        if (!file_exists($this->storageFile)) {
            file_put_contents($this->storageFile, json_encode(['incidents' => []]));
        }
    }
    
    public function getAll() {
        $data = json_decode(file_get_contents($this->storageFile), true);
        return $data['incidents'] ?? [];
    }
    
    public function getById($id) {
        $incidents = $this->getAll();
        return $incidents[$id] ?? null;
    }
    
    public function create($data) {
        $incidents = $this->getAll();
        
        $newId = count($incidents) > 0 ? max(array_keys($incidents)) + 1 : 1;
        
        $incident = [
            'id' => $newId,
            'title' => $data['title'],
            'description' => $data['description'] ?? '',
            'assignee_id' => $data['assignee_id'],
            'status' => 'new',
            'priority' => $data['priority'] ?? 'medium',
            'created_at' => date('c'),
            'updated_at' => date('c')
        ];
        
        $incidents[$newId] = $incident;
        
        file_put_contents($this->storageFile, json_encode([
            'incidents' => $incidents
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        
        return $incident;
    }
    
    public function update($id, $data) {
        $incidents = $this->getAll();
        
        if (!isset($incidents[$id])) {
            return false;
        }
        
        $allowedFields = ['title', 'description', 'assignee_id', 'status', 'priority'];
        
        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $incidents[$id][$field] = $data[$field];
            }
        }
        
        $incidents[$id]['updated_at'] = date('c');
        
        file_put_contents($this->storageFile, json_encode([
            'incidents' => $incidents
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        
        return $incidents[$id];
    }
    
    public function updateStatus($id, $status) {
        return $this->update($id, ['status' => $status]);
    }
}
?>