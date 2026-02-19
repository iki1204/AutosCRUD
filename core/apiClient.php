<?php
require_once __DIR__ . '/../config/app.php';

class ApiClient {
    private $baseUrl;
    
    public function __construct() {
        $this->baseUrl = FULL_URL;
    }
    
    private function request($method, $endpoint, $data = null) {
        $url = $this->baseUrl . $endpoint;
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        
        // Pasar credenciales de MySQL en headers
        $headers = [
            'Content-Type: application/json',
            'X-DB-Username: ' . ($_SESSION['db_username'] ?? ''),
            'X-DB-Password: ' . ($_SESSION['db_password'] ?? '')
        ];
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        
        if ($data !== null && in_array($method, ['POST', 'PUT'])) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        return [
            'status' => $httpCode,
            'data' => json_decode($response, true)
        ];
    }
    
    public function get($endpoint) {
        return $this->request('GET', $endpoint);
    }
    
    public function post($endpoint, $data) {
        return $this->request('POST', $endpoint, $data);
    }
    
    public function put($endpoint, $data) {
        return $this->request('PUT', $endpoint, $data);
    }
    
    public function delete($endpoint) {
        return $this->request('DELETE', $endpoint);
    }
}
?>