<?php
$servername = "localhost";
$username = "root";  // Default XAMPP username
$password = "";      // Default XAMPP password (empty)
$dbname = "burgerhub_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to get menu items from database
function getMenuItems()
{
    global $conn;

    $sql = "SELECT * FROM menu_items WHERE active = 1 ORDER BY category, name";
    $result = $conn->query($sql);

    $menuItems = array();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $menuItems[] = $row;
        }
    }

    return $menuItems;
}

// Function to add a new order
function addOrder($customer_name, $customer_email, $customer_phone, $items, $total_amount)
{
    global $conn;

    // Insert order
    $sql = "INSERT INTO orders (customer_name, customer_email, customer_phone, total_amount, order_date) 
            VALUES (?, ?, ?, ?, NOW())";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssd", $customer_name, $customer_email, $customer_phone, $total_amount);

    if ($stmt->execute()) {
        $order_id = $stmt->insert_id;

        // Insert order items
        foreach ($items as $item) {
            $item_sql = "INSERT INTO order_items (order_id, menu_item_id, quantity, price) 
                         VALUES (?, ?, ?, ?)";
            $item_stmt = $conn->prepare($item_sql);
            $item_stmt->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
            $item_stmt->execute();
            $item_stmt->close();
        }

        $stmt->close();
        return $order_id;
    } else {
        $stmt->close();
        return false;
    }
}

// Function to save contact form submission
function saveContactMessage($name, $email, $message)
{
    global $conn;

    $sql = "INSERT INTO contact_messages (name, email, message, submission_date) 
            VALUES (?, ?, ?, NOW())";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $name, $email, $message);

    $result = $stmt->execute();
    $stmt->close();

    return $result;
}

// Close connection (call this at the end of your script)
function closeConnection()
{
    global $conn;
    $conn->close();
}
