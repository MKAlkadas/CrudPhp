<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /CrudPhp/admin/login.php");
    exit;
}

include_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

$message = "";

// Add User
if (isset($_POST['add_user'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $query = "INSERT INTO users (username, password) VALUES (?, ?)";
    $stmt = $db->prepare($query);
    try {
        if ($stmt->execute([$username, $password])) {
            $message = "تم إضافة المستخدم بنجاح";
        }
    } catch(PDOException $e) {
        $message = "خطأ: قد يكون اسم المستخدم موجوداً مسبقاً";
    }
}

// Delete User
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    // Prevent deleting self
    if ($id == $_SESSION['user_id']) {
        $message = "لا يمكنك حذف نفسك!";
    } else {
        $query = "DELETE FROM users WHERE id = ?";
        $stmt = $db->prepare($query);
        if ($stmt->execute([$id])) {
            $message = "تم حذف المستخدم بنجاح";
        }
    }
}

// Fetch users
$query = "SELECT id, username, created_at FROM users ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1>إدارة المستخدمين (المدراء)</h1>
    <button onclick="document.getElementById('add-form').toggleAttribute('hidden')" class="btn btn-primary">إضافة مدير جديد</button>
</div>

<?php if($message): ?>
    <div style="background: <?php echo strpos($message, 'خطأ') !== false ? '#fee2e2' : '#d1fae5'; ?>; color: <?php echo strpos($message, 'خطأ') !== false ? '#ef4444' : '#065f46'; ?>; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
        <?php echo $message; ?>
    </div>
<?php endif; ?>

<div id="add-form" hidden style="background: white; padding: 1.5rem; border-radius: 1rem; margin-bottom: 2rem; border: 1px solid var(--border-color);">
    <form method="POST">
        <div class="form-group">
            <label>اسم المستخدم</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>كلمة المرور</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" name="add_user" class="btn btn-primary">إضافة</button>
    </form>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>اسم المستخدم</th>
                <th>تاريخ الإضافة</th>
                <th>التحكم</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($users as $user): ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo $user['username']; ?></td>
                <td><?php echo $user['created_at']; ?></td>
                <td>
                    <?php if($user['id'] != $_SESSION['user_id']): ?>
                        <a href="?delete=<?php echo $user['id']; ?>" class="btn btn-danger" onclick="return confirm('هل أنت متأكد؟')">حذف</a>
                    <?php else: ?>
                        <span style="color: var(--text-muted);">أنت حالياً</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
