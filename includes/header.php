<?php
require_once __DIR__ . '/../config/session.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авто-сервис &laquo;П42&raquo; — Профессиональный ремонт автомобилей</title>
    <meta name="description" content="Авто-сервис П42 в Архангельске. Профессиональный ремонт и обслуживание автомобилей. Гарантия качества, опыт с 2010 года.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/autoservice-p42/css/style.css">
    <style>
        :root {
            --yellow: #FFD700;
            --yellow-gradient: linear-gradient(135deg, #FFD700 0%, #F5C800 100%);
            --black: #0A0A0A;
            --gray-100: #F8F8FA;
            --gray-200: #E8E8EC;
            --gray-300: #D1D1D6;
            --gray-400: #AEAEB6;
            --gray-500: #8E8E98;
            --gray-600: #6C6C7A;
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.06);
            --shadow-md: 0 8px 32px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 20px 60px rgba(0, 0, 0, 0.12);
            --shadow-xl: 0 30px 80px rgba(0, 0, 0, 0.18);
            --shadow-glow: 0 8px 40px rgba(255, 215, 0, 0.25);
            --radius-sm: 8px;
            --radius-md: 16px;
            --radius-lg: 24px;
            --radius-xl: 32px;
            --transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="/autoservice-p42/index.php">
                <img src="/autoservice-p42/logo.png" alt="Авто-сервис П42" height="50" style="height: 50px; width: auto;">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation" id="burgerBtn">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="/autoservice-p42/index.php">
                            <span>Главная</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'services.php' ? 'active' : ''; ?>" href="/autoservice-p42/services.php">
                            <span>Услуги</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>" href="/autoservice-p42/about.php">
                            <span>О нас</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'reviews.php' ? 'active' : ''; ?>" href="/autoservice-p42/reviews.php">
                            <span>Отзывы</span>
                        </a>
                    </li>
                    <?php if (isset($_SESSION['client_logged_in']) && $_SESSION['client_logged_in'] === true): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'cabinet.php' ? 'active' : ''; ?>" href="/autoservice-p42/client/cabinet.php">
                                <span>Личный кабинет</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/autoservice-p42/client/logout.php">
                                <span>Выйти</span>
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/autoservice-p42/client/login.php">
                                <span>Войти</span>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <main>
        <div class="container">