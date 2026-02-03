<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : 'read';

if ($method == 'GET') {
    if ($action == 'read') {
        $query = "SELECT news.id, news.title, news.content, news.image, news.created_at, sections.name as section_name 
                  FROM news 
                  LEFT JOIN sections ON news.section_id = sections.id 
                  ORDER BY news.created_at DESC";
        
        if (isset($_GET['section_id'])) {
             $query = "SELECT news.id, news.title, news.content, news.image, news.created_at, sections.name as section_name 
                  FROM news 
                  LEFT JOIN sections ON news.section_id = sections.id 
                  WHERE news.section_id = " . intval($_GET['section_id']) . "
                  ORDER BY news.created_at DESC";
        }

        $stmt = $db->prepare($query);
        $stmt->execute();
        $num = $stmt->rowCount();

        if($num > 0) {
            $news_arr = array();
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                // Adjust image path for API full URL if needed, for now relative
                // Assuming app runs on localhost/CrudPhp
                $row['image_url'] = "http://" . $_SERVER['HTTP_HOST'] . "/CrudPhp/uploads/" . $row['image'];
                array_push($news_arr, $row);
            }
            echo json_encode($news_arr);
        } else {
            echo json_encode(array());
        }
    } elseif ($action == 'single' && isset($_GET['id'])) {
        $query = "SELECT news.id, news.title, news.content, news.image, news.created_at, sections.name as section_name 
                  FROM news 
                  LEFT JOIN sections ON news.section_id = sections.id 
                  WHERE news.id = ? 
                  LIMIT 0,1";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $_GET['id']);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
             $row['image_url'] = "http://" . $_SERVER['HTTP_HOST'] . "/CrudPhp/uploads/" . $row['image'];
            echo json_encode($row);
        } else {
            echo json_encode(array("message" => "News not found."));
        }
    }
}
?>
