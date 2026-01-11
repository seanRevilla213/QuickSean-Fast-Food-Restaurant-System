<?php
// add_menu_item.php
require_once 'db_connection.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (isset($data['name']) && isset($data['description']) && isset($data['price']) && 
        isset($data['category']) && isset($data['image'])) {
        
        $result = addMenuItem(
            $data['name'],
            $data['description'],
            $data['price'],
            $data['category'],
            $data['image']
        );
        
        echo json_encode($result);
    } else {
        echo json_encode(array('success' => false, 'error' => 'Missing required fields'));
    }
} else {
    echo json_encode(array('success' => false, 'error' => 'Invalid request method'));
}
?>