<?php

require __DIR__ . "/../db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(404);
    require __DIR__ . "/../pages/404.php";
    exit;
}

$username = $_POST["username"];
$email = $_POST["email"];
$password = $_POST["password"];
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);
$token = bin2hex(random_bytes(32));
$expiresAt = date("Y-m-d H:i:s", time() + 3600);

if (empty($username) || empty($email) || empty($password)) {
    http_response_code(400);
    exit("❌ Error: Missing Fields.");
};

$db = connectDB();

$stmt = $db->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password);");
$stmt->execute([
    ":username" => $username,
    ":email" => $email,
    ":password" => $hashedPassword,
]);

// set session
$stmt2 = $db->prepare("INSERT INTO sessions (token, user_id, expires_at) VALUES (:token, :user_id, :expires_at);");
$stmt2->execute([
    ":token" => $token,
    ":user_id" => $db->lastInsertId(),
    ":expires_at" => $expiresAt,
]);

// Set cookie for session
setcookie("session_token", $token, [
    "expires"  => time() + 3600,
    "path"     => "/",
    "httponly" => true,
    "secure"   => true,   // use HTTPS
    "samesite" => "Strict"
]);

header("Location: /");
exit;
