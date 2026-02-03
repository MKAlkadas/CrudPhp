<?php
session_start();
include_once 'config/database.php';
$database = new Database();
$db = $database->getConnection();

if(!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);
$query = "SELECT news.*, sections.name as section_name 
          FROM news 
          LEFT JOIN sections ON news.section_id = sections.id 
          WHERE news.id = ?";
$stmt = $db->prepare($query);
$stmt->execute([$id]);
$news = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$news) {
    header("Location: index.php");
    exit;
}

include 'includes/header.php';
?>

<div style="max-width: 800px; margin: 3rem auto;">
    <a href="index.php" style="color: var(--text-muted); text-decoration: none; display: inline-block; margin-bottom: 2rem;">&rarr; العودة للرئيسية</a>
    
    <span style="background: #eef2ff; color: var(--primary-color); padding: 0.25rem 0.75rem; border-radius: 1rem; font-size: 0.875rem; font-weight: 600;">
        <?php echo $news['section_name']; ?>
    </span>
    
    <h1 style="font-size: 2.5rem; margin: 1rem 0 0.5rem 0;"><?php echo $news['title']; ?></h1>
    <p style="color: var(--text-muted); margin-bottom: 2rem;">نُشر بتاريخ: <?php echo date('Y-m-d H:i', strtotime($news['created_at'])); ?></p>
    
    <?php if($news['image']): ?>
        <img src="/CrudPhp/uploads/<?php echo $news['image']; ?>" style="width: 100%; border-radius: 1rem; margin-bottom: 2.5rem; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);">
    <?php endif; ?>
    
    <div style="font-size: 1.2rem; line-height: 1.8; color: #374151;">
        <?php echo nl2br($news['content']); ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
