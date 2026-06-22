<?php
require_once 'config/database.php';
include 'includes/header.php';
?>

<section class="hero-section">
    <div class="container text-center">
        <div class="badge-container">
            <span class="badge-item">Основан в 2010</span>
            <span class="badge-item">Более 10 000 клиентов</span>
            <span class="badge-item">Гарантия качества</span>
        </div>
        
        <h1>
            Профессиональный<br>
            <span class="highlight">автосервис</span> в Архангельске
        </h1>
        
        <p class="lead">
            Ремонт и обслуживание автомобилей любой сложности.<br>
            Современное оборудование, опытные мастера, честные цены.
        </p>
        
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="services.php" class="btn btn-primary">Наши услуги</a>
            <a href="reviews.php" class="btn btn-outline-primary">Отзывы клиентов</a>
        </div>
    </div>
</section>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card h-100 text-center animate-fade-up animate-delay-1">
            <div class="card-body">
                <div class="service-icon-box">⚙</div>
                <h5 class="card-title">Профессиональный ремонт</h5>
                <p class="card-text">Квалифицированные мастера с опытом работы более 10 лет. Решаем задачи любой сложности.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 text-center animate-fade-up animate-delay-2">
            <div class="card-body">
                <div class="service-icon-box">🛡</div>
                <h5 class="card-title">Гарантия качества</h5>
                <p class="card-text">Даем гарантию на все виды работ. Используем только качественные запчасти от проверенных поставщиков.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 text-center animate-fade-up animate-delay-3">
            <div class="card-body">
                <div class="service-icon-box">⏱</div>
                <h5 class="card-title">Быстрое обслуживание</h5>
                <p class="card-text">Оперативно выполняем работы без потери качества. Ценим ваше время и соблюдаем сроки.</p>
            </div>
        </div>
    </div>
</div>

<?php
$stmt = $pdo->query("SELECT * FROM reviews WHERE is_approved = TRUE ORDER BY created_at DESC LIMIT 3");
$recentReviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php if (!empty($recentReviews)): ?>
<div class="mt-5">
    <h3 class="page-title text-center" style="text-align: center !important;">
        Отзывы клиентов
    </h3>
    <div class="row g-4">
        <?php foreach($recentReviews as $index => $review): ?>
        <div class="col-md-4">
            <div class="review-card animate-fade-up" style="animation-delay: <?php echo $index * 0.1 + 0.3; ?>s;">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="author"><?php echo htmlspecialchars($review['author']); ?></span>
                    <span class="rating">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <?php if($i <= $review['rating']): ?>
                                <span class="star-filled">★</span>
                            <?php else: ?>
                                <span class="star-empty">★</span>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </span>
                </div>
                <p class="review-text"><?php echo htmlspecialchars(substr($review['text'], 0, 120)) . '…'; ?></p>
                <span class="date"><?php echo date('d.m.Y', strtotime($review['created_at'])); ?></span>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
        <a href="reviews.php" class="btn btn-outline-primary">Читать все отзывы</a>
    </div>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>