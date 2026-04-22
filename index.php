<?php
header("Content-Type: application/json");
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];

// Get the ID from URL if present (e.g., /products-api/index.php/1)
$id = null;
if (preg_match('/\/(\d+)$/', $uri, $matches)) {
    $id = $matches[1];
}

switch ($method) {
    case 'GET':
        if ($id) {
            // Get single product
            $result = $conn->query("SELECT * FROM products WHERE id=$id");
            echo json_encode($result->fetch_assoc());
        } else {
            // Get all products
            $result = $conn->query("SELECT * FROM products");
            $products = [];
            while ($row = $result->fetch_assoc()) {
                $products[] = $row;
            }
            echo json_encode($products);
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        if (!isset($data['product']) || !isset($data['price'])) {
            echo json_encode(["error" => "product and price are required"]);
            break;
        }
        $product = $conn->real_escape_string($data['product']);
        $price = $conn->real_escape_string($data['price']);
        $conn->query("INSERT INTO products (product, price) VALUES ('$product', '$price')");
        echo json_encode(["message" => "Product created", "id" => $conn->insert_id]);
        break;

    case 'PUT':
        $data = json_decode(file_get_contents("php://input"), true);
        $product = $conn->real_escape_string($data['product']);
        $price = $conn->real_escape_string($data['price']);
        $conn->query("UPDATE products SET product='$product', price='$price' WHERE id=$id");
        echo json_encode(["message" => "Product updated"]);
        break;

    case 'DELETE':
        $conn->query("DELETE FROM products WHERE id=$id");
        echo json_encode(["message" => "Product deleted"]);
        break;
}
?>