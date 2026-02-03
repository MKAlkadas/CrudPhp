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

// Image Upload Directory
$target_dir = "../uploads/";
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

// Add News
if (isset($_POST['add_news'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $section_id = $_POST['section_id'];
    $image_name = "";

    if ($_FILES["image"]["name"]) {
        $image_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
    }

    $query = "INSERT INTO news (title, content, section_id, image) VALUES (?, ?, ?, ?)";
    $stmt = $db->prepare($query);
    if ($stmt->execute([$title, $content, $section_id, $image_name])) {
        $message = "تم إضافة الخبر بنجاح";
    }
}

// Delete News
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    // Get image name to delete file
    $img_stmt = $db->prepare("SELECT image FROM news WHERE id = ?");
    $img_stmt->execute([$id]);
    $news_item = $img_stmt->fetch(PDO::FETCH_ASSOC);
    if ($news_item && $news_item['image']) {
        @unlink($target_dir . $news_item['image']);
    }

    $query = "DELETE FROM news WHERE id = ?";
    $stmt = $db->prepare($query);
    if ($stmt->execute([$id])) {
        $message = "تم حذف الخبر بنجاح";
    }
}

// Fetch News
$query = "SELECT news.*, sections.name as section_name 
          FROM news 
          LEFT JOIN sections ON news.section_id = sections.id 
          ORDER BY news.created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$news_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch Sections for dropdown
$sec_stmt = $db->prepare("SELECT * FROM sections");
$sec_stmt->execute();
$sections_dropdown = $sec_stmt->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1>إدارة الأخبار</h1>
    <button onclick="document.getElementById('add-form').toggleAttribute('hidden')" class="btn btn-primary">إضافة خبر جديد</button>
</div>

<?php if($message): ?>
    <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
        <?php echo $message; ?>
    </div>
<?php endif; ?>

<div id="add-form" hidden style="background: white; padding: 1.5rem; border-radius: 1rem; margin-bottom: 2rem; border: 1px solid var(--border-color);">
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>عنوان الخبر</label>
            <input type="text" name="title" required>
        </div>
        <div class="form-group">
            <label>القسم</label>
            <select name="section_id" required>
                <option value="">اختر القسم</option>
                <?php foreach($sections_dropdown as $sec): ?>
                    <option value="<?php echo $sec['id']; ?>"><?php echo $sec['name']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>المحتوى</label>
            <textarea name="content" rows="5" required></textarea>
        </div>
        <div class="form-group">
            <label>الصورة</label>
            <input type="file" name="image" accept="image/*">
        </div>
        <button type="submit" name="add_news" class="btn btn-primary">نشر الخبر</button>
    </form>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>الصورة</th>
                <th>العنوان</th>
                <th>القسم</th>
                <th>التاريخ</th>
                <th>التحكم</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($news_list as $item): ?>
            <tr>
                <td>
                    <?php if($item['image']): ?>
                        <img src="/CrudPhp/uploads/<?php echo $item['image']; ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 0.25rem;">
                    <?php else: ?>
                        <div style="width: 50px; height: 50px; background: #eee; border-radius: 0.25rem;"></div>
                    <?php endif; ?>
                </td>
                <td><?php echo $item['title']; ?></td>
                <td><?php echo $item['section_name']; ?></td>
                <td><?php echo date('Y-m-d', strtotime($item['created_at'])); ?></td>
                <td>
                    <a href="?delete=<?php echo $item['id']; ?>" class="btn btn-danger" onclick="return confirm('هل أنت متأكد؟')">حذف</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
