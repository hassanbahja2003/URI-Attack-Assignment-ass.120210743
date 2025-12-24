<?php
session_start();

if (!isset($_SESSION['role'])) {
    http_response_code(401);
    die("Access Denied");
}

$requestedType = $_GET['type'] ?? 'user';


if ($requestedType === 'admin' && $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    die("Unauthorized Access");
}


if ($requestedType === 'admin') {
    
    echo "Admin Report";
} else {
  
    echo "User Report";
}
?>
