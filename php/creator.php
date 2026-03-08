<?php
// --- 1. THE PROCESSING LOGIC ---
// Only runs if data is being POSTed to this file
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the raw JSON from the HTML fetch
    $jsonRaw = file_get_contents('php://input');
    $inputObject = json_decode($jsonRaw);

    if ($inputObject) {
       
        echo getUserInfo($inputObject);
        exit; 
    }
}

// --- 2. THE SPECIFIC FUNCTION ---
function getUserInfo($inputObject) {
    $host = 'localhost'; $db = 'example'; $user = 'example'; $pass = 'example';
    $sql = "INSERT INTO `info`(`ID`, `DATA`) VALUES (UUID(), ?)";

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $stmt = $pdo->prepare($sql);
        $jsonString = json_encode($inputObject);
        $stmt->execute([$jsonString]);
        
        return $pdo->lastInsertId();

    } catch (PDOException $e) {
        return "Error: " . $e->getMessage();
    }
}
?>
