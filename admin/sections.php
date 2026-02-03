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

// Add Section
if (isset($_POST['add_section'])) {
    $name = $_POST['name'];
    $query = "INSERT INTO sections (name) VALUES (?)";
    $stmt = $db->prepare($query);
    if ($stmt->execute([$name])) {
        $message = "تم إضافة القسم بنجاح";
    }
}

// Delete Section
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = "DELETE FROM sections WHERE id = ?";
    $stmt = $db->prepare($query);
    if ($stmt->execute([$id])) {
        $message = "تم حذف القسم بنجاح";
    }
}

// Fetch sections
$query = "SELECT * FROM sections ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$sections = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1>إدارة الأقسام</h1>
    <button onclick="document.getElementById('add-form').toggleAttribute('hidden')" class="btn btn-primary">إضافة قسم جديد</button>
</div>

<?php if($message): ?>
    <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
        <?php echo $message; ?>
    </div>
<?php endif; ?>

<div id="add-form" hidden style="background: white; padding: 1.5rem; border-radius: 1rem; margin-bottom: 2rem; border: 1px solid var(--border-color);">
    <form method="POST">
        <div class="form-group">
            <label>اسم القسم</label>
            <input type="text" name="name" required>
        </div>
        <button type="submit" name="add_section" class="btn btn-primary">حفظ</button>
    </form>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>الاسم</th>
                <th>تاريخ الإضافة</th>
                <th>التحكم</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($sections as $section): ?>
            <tr>
                <td><?php echo $section['id']; ?></td>
                <td><?php echo $section['name']; ?></td>
                <td><?php echo $section['created_at']; ?></td>
                <td>
                    <a href="?delete=<?php echo $section['id']; ?>" class="btn btn-danger" onclick="return confirm('هل أنت متأكد؟')">حذف</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
