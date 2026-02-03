<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'GET') {
    $query = "SELECT id, name FROM sections ORDER BY name";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $sections_arr = array();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        array_push($sections_arr, $row);
    }
    echo json_encode($sections_arr);
}
?>
