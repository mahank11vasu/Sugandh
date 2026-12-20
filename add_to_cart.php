<?php
require_once "db_connect.php";

// Get the JSON data from the request body
$jsonData = file_get_contents('php://input');
$productQuantities = json_decode($jsonData, true);

// Retrieve the logged-in user's email from the session variable
session_start();
$userEmail = $_SESSION['email'];

$result = db_query($conn, "SELECT id FROM users WHERE email = ?", "s", [$userEmail]);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $userID = $row['id'];

    // Iterate over the productQuantities array
    foreach ($productQuantities as $item) {
        $productID = (int) $item['productID'];
        $quantity = max(1, (int) $item['quantity']);

        $result = db_query($conn, "SELECT Image, Name, Description, Price FROM products WHERE ProductID = ?", "i", [$productID]);

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $image = $row['Image'];
            $name = $row['Name'];
            $description = $row['Description'];
            $price = $row['Price'];

            $inserted = db_query($conn,
                "INSERT INTO cart (UserID, ProductID, PName, Quantity, Price, Image) VALUES (?, ?, ?, ?, ?, ?)",
                "iisids", [$userID, $productID, $name, $quantity, $price, $image]);
            if ($inserted === true) {
                echo "Product added to cart successfully.";
            } else {
                echo "Error adding product to cart.";
            }
        } else {
            echo "Product not found.";
        }
    }
} else {
    echo "User not found.";
}

$conn->close();
?>
