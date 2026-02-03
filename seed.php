<?php
include_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

$username = 'admin';
$password = 'admin123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Check if user exists
$check = $db->prepare("SELECT id FROM users WHERE username = ?");
$check->execute([$username]);

if ($check->rowCount() == 0) {
    $query = "INSERT INTO users (username, password) VALUES (?, ?)";
    $stmt = $db->prepare($query);
    if ($stmt->execute([$username, $hashed_password])) {
        echo "Admin user created successfully!<br>";
        echo "Username: admin<br>Password: admin123";
    } else {
        echo "Error creating admin user.";
    }
} else {
    echo "Admin user already exists.";
}

// Add some sample sections
$sections = ['أخبار عالمية', 'رياضة', 'تكنولوجيا', 'فن وثقافة'];
foreach ($sections as $name) {
    $s_check = $db->prepare("SELECT id FROM sections WHERE name = ?");
    $s_check->execute([$name]);
    if ($s_check->rowCount() == 0) {
        $db->prepare("INSERT INTO sections (name) VALUES (?)")->execute([$name]);
    }
}
echo "<br>Sample sections seeded.";
?>
