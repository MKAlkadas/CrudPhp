<?php
session_start();
include_once 'config/database.php';
$database = new Database();
$db = $database->getConnection();

// Fetch Latest News
$query = "SELECT news.*, sections.name as section_name 
          FROM news 
          LEFT JOIN sections ON news.section_id = sections.id 
          ORDER BY news.created_at DESC";

if (isset($_GET['section'])) {
    $query = "SELECT news.*, sections.name as section_name 
              FROM news 
              LEFT JOIN sections ON news.section_id = sections.id 
              WHERE news.section_id = " . intval($_GET['section']) . "
              ORDER BY news.created_at DESC";
}

$stmt = $db->prepare($query);
$stmt->execute();
$news_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch Sections for filter
$sec_stmt = $db->prepare("SELECT * FROM sections");
$sec_stmt->execute();
$sections = $sec_stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<header style="text-align: center; margin: 3rem 0;">
    <h1 style="font-size: 2.5rem; margin-bottom: 1rem;">أحدث الأخبار</h1>
    <p style="color: var(--text-muted);">ابق على اطلاع بآخر المستجدات والأحداث</p>
</header>

<div style="margin-bottom: 2rem; display: flex; gap: 0.5rem; flex-wrap: wrap; justify-content: center;">
    <a href="index.php" class="btn <?php echo !isset($_GET['section']) ? 'btn-primary' : ''; ?>" style="border: 1px solid #e5e7eb; <?php echo isset($_GET['section']) ? 'background:white; color:black;' : ''; ?>">الكل</a>
    <?php foreach($sections as $sec): ?>
        <a href="?section=<?php echo $sec['id']; ?>" 
           class="btn <?php echo (isset($_GET['section']) && $_GET['section'] == $sec['id']) ? 'btn-primary' : ''; ?>" 
           style="border: 1px solid #e5e7eb; <?php echo (!isset($_GET['section']) || $_GET['section'] != $sec['id']) ? 'background:white; color:black;' : ''; ?>">
            <?php echo $sec['name']; ?>
        </a>
    <?php endforeach; ?>
</div>

<?php if(count($news_list) > 0): ?>
    <div class="news-grid">
        <?php foreach($news_list as $news): ?>
            <div class="card">
                <?php if($news['image']): ?>
                    <img src="/CrudPhp/uploads/<?php echo $news['image']; ?>" alt="<?php echo $news['title']; ?>">
                <?php else: ?>
                    <div style="height: 200px; background: #f3f4f6; display: flex; align-items: center; justify-content: center; color: #9ca3af;">لا توجد صورة</div>
                <?php endif; ?>
                <div class="card-content">
                    <span style="font-size: 0.8rem; color: var(--primary-color); font-weight: 600; text-transform: uppercase;">
                        <?php echo $news['section_name']; ?>
                    </span>
                    <h3 class="card-title"><?php echo $news['title']; ?></h3>
                    <p class="card-text">
                        <?php echo mb_substr(strip_tags($news['content']), 0, 120) . '...'; ?>
                    </p>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem;">
                        <span style="font-size: 0.8rem; color: var(--text-muted);">
                            <?php echo date('Y-m-d', strtotime($news['created_at'])); ?>
                        </span>
                        <a href="news_detail.php?id=<?php echo $news['id']; ?>" style="color: var(--primary-color); text-decoration: none; font-weight: 600;">اقرأ المزيد &larr;</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div style="text-align: center; padding: 4rem; color: var(--text-muted);">
        <h2>لا توجد أخبار حالياً في هذا القسم.</h2>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
