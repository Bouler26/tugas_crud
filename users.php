<?php
header("Content-Type: application/json");
include "db.php";

$request = $_GET['request'] ?? "";
$method  = $_SERVER['REQUEST_METHOD'];
$parts   = explode("/", $request);

$resource = $parts[0];
$id = $parts[1] ?? null;

if ($resource !== "users") {
    echo json_encode(["message" => "Endpoint not found"]);
    exit;
}

// GET ALL /users
if ($method == "GET" && !$id) {
    $result = $conn->query("SELECT * FROM users");
    $data = $result->fetch_all(MYSQLI_ASSOC);
    echo json_encode($data);
    exit;
}

// GET BY ID /users/{id}
if ($method == "GET" && $id) {
    $result = $conn->query("SELECT * FROM users WHERE id=$id");
    echo json_encode($result->fetch_assoc());
    exit;
}

// POST /users
if ($method == "POST") {
    $input = json_decode(file_get_contents("php://input"), true);
    $username = $input['username'];
    $email = $input['email'];
    $password = $input['password'];

    $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
    $conn->query($sql);

    echo json_encode(["message" => "User Created"]);
    exit;
}

// PUT /users/{id}
if ($method == "PUT" && $id) {
    $input = json_decode(file_get_contents("php://input"), true);
    $username = $input['username'];
    $email = $input['email'];
    $password = $input['password'];

    $sql = "UPDATE users SET username='$username', email='$email', password='$password' WHERE id=$id";
    $conn->query($sql);

    echo json_encode(["message" => "User Updated"]);
    exit;
}

// DELETE /users/{id}
if ($method == "DELETE" && $id) {
    $conn->query("DELETE FROM users WHERE id=$id");
    echo json_encode(["message" => "User Deleted"]);
    exit;
}

echo json_encode(["message" => "Invalid Request"]);
