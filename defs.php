<?php
function requireUser()
{
    $db = connectDB();
    $token = null;

    if (isset($_COOKIE["session_token"])) {
        $token = $_COOKIE["session_token"];
        $stmt = $db->prepare("SELECT expires_at FROM sessions WHERE token = :token");
        $stmt->execute([
            ":token" => $token,
        ]);
    }
}
