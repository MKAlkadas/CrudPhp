<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /CrudPhp/admin/login.php");
    exit;
}

include_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Get Stats
$news_count = $db->query("SELECT count(*) FROM news")->fetchColumn();
$sections_count = $db->query("SELECT count(*) FROM sections")->fetchColumn();
$users_count = $db->query("SELECT count(*) FROM users")->fetchColumn();

include '../includes/header.php';
?>

<h1 style="margin-bottom: 2rem;">لوحة التحكم - نظرة عامة</h1>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
    <div style="background: white; padding: 2rem; border-radius: 1rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center; border-bottom: 4px solid var(--primary-color);">
        <h3 style="color: var(--text-muted); font-size: 1rem;">إجمالي الأخبار</h3>
        <p style="font-size: 2.5rem; font-weight: 700; color: var(--primary-color);"><?php echo $news_count; ?></p>
    </div>
    <div style="background: white; padding: 2rem; border-radius: 1rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center; border-bottom: 4px solid var(--success);">
        <h3 style="color: var(--text-muted); font-size: 1rem;">الأقسام</h3>
        <p style="font-size: 2.5rem; font-weight: 700; color: var(--success);"><?php echo $sections_count; ?></p>
    </div>
    <div style="background: white; padding: 2rem; border-radius: 1rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); text-align: center; border-bottom: 4px solid var(--danger);">
        <h3 style="color: var(--text-muted); font-size: 1rem;">المستخدمين</h3>
        <p style="font-size: 2.5rem; font-weight: 700; color: var(--danger);"><?php echo $users_count; ?></p>
    </div>
</div>

<div style="background: white; padding: 2rem; border-radius: 1rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
    <h2 style="margin-bottom: 1.5rem;">الوصول السريع</h2>
    <div style="display: flex; gap: 1rem;">
        <a href="news.php" class="btn btn-primary">إضافة خبر</a>
        <a href="sections.php" class="btn btn-primary" style="background: var(--success);">إدارة الأقسام</a>
        <a href="/CrudPhp/index.php" target="_blank" class="btn" style="background: #374151; color: white;">عرض الموقع</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
