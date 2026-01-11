<?php
header('Content-Type: application/json');
require_once 'db_connection.php';

// Get the raw POST data
$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['name']) && isset($data['description']) && isset($data['price']) && isset($data['category']) && isset($data['image'])) {
    $name = $data['name'];
    $description = $data['description'];
    $price = $data['price'];
    $category = $data['category'];
    $image = $data['image'];

    // Add the new menu item to the database
    $newItemId = addMenuItem($name, $description, $price, $category, $image);

    function addMenuItem($name, $description, $price, $category, $image)
    {
        global $db; // Assuming $db is your database connection object
        $stmt = $db->prepare("INSERT INTO menu_items (name, description, price, category, image) VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("ssdss", $name, $description, $price, $category, $image);
            if ($stmt->execute()) {
                return $stmt->insert_id; // Return the ID of the newly inserted item
            }
        }
        return false; // Return false if insertion fails
    }

    if ($newItemId !== false) {
        echo json_encode(['success' => true, 'id' => $newItemId]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to add menu item']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid input']);
}

// Close the database connection
closeConnection();
