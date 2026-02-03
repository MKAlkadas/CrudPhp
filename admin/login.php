<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: /CrudPhp/admin/index.php");
    exit;
}

include_once '../config/database.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT id, username, password FROM users WHERE username = :username";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: /CrudPhp/admin/index.php");
    } else {
        $error = "اسم المستخدم أو كلمة المرور غير صحيحة";
    }
}

include '../includes/header.php';
?>

<div style="max-width: 400px; margin: 4rem auto; background: white; padding: 2rem; border-radius: 1rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
    <h2 style="text-align: center; margin-bottom: 2rem;">تسجيل الدخول</h2>
    
    <?php if($error): ?>
        <div style="background: #fee2e2; color: #ef4444; padding: 0.75rem; border-radius: 0.5rem; margin-bottom: 1rem; text-align: center;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>اسم المستخدم</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>كلمة المرور</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%;">دخول</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
