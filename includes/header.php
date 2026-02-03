<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة الأخبار</title>
    <link rel="stylesheet" href="/CrudPhp/assets/css/style.css">
</head>
<body>
    <nav>
        <div class="container">
            <a href="/CrudPhp/index.php" class="logo">بوابة الأخبار</a>
            <div class="nav-links">
                <a href="/CrudPhp/index.php">الرئيسية</a>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="/CrudPhp/admin/index.php">لوحة التحكم</a>
                    <a href="/CrudPhp/admin/news.php">إدارة الأخبار</a>
                    <a href="/CrudPhp/admin/sections.php">الأقسام</a>
                    <a href="/CrudPhp/admin/users.php">المستخدمين</a>
                    <a href="/CrudPhp/admin/logout.php" class="btn btn-danger" style="color:white">خروج</a>
                <?php else: ?>
                    <a href="/CrudPhp/admin/login.php" class="btn btn-primary" style="color:white">دخول الإدارة</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <div class="container">
