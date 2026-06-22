<?php
require_once 'config/database.php';
include 'includes/header.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_review'])) {
    $author = trim($_POST['author']);
    $text = trim($_POST['text']);
    $rating = (int)$_POST['rating'];
    
    if (!empty($author) && !empty($text) && $rating >= 1 && $rating <= 5) {
        $stmt = $pdo->prepare("INSERT INTO reviews (author, text, rating) VALUES (?, ?, ?)");
        if ($stmt->execute([$author, $text, $rating])) {
            $message = '<div class="alert alert-success alert-dismissible fade show">
                            <strong>Спасибо!</strong> Ваш отзыв отправлен на модерацию.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>';
        }
    } else {
        $message = '<div class="alert alert-danger alert-dismissible fade show">
                        <strong>Ошибка!</strong> Пожалуйста, заполните все поля корректно.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>';
    }
}

$stmt = $pdo->query("SELECT * FROM reviews WHERE is_approved = TRUE ORDER BY created_at DESC");
$reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

$avgRating = 0;
if (count($reviews) > 0) {
    $total = 0;
    foreach ($reviews as $r) {
        $total += $r['rating'];
    }
    $avgRating = round($total / count($reviews), 1);
}
?>

<h2 class="page-title">Отзывы наших клиентов</h2>

<?php echo $message; ?>

<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="stat-box animate-fade-up">
            <div class="stat-number"><?php echo count($reviews); ?></div>
            <div class="stat-label">Всего отзывов</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-box animate-fade-up animate-delay-1">
            <div class="stat-number"><?php echo $avgRating > 0 ? $avgRating : '—'; ?></div>
            <div class="stat-label">Средний рейтинг</div>
            <?php if ($avgRating > 0): ?>
                <div class="rating mt-2">
                    <?php for($i = 1; $i <= 5; $i++): ?>
                        <?php if($i <= round($avgRating)): ?>
                            <span class="star-filled">★</span>
                        <?php else: ?>
                            <span class="star-empty">★</span>
                        <?php endif; ?>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-box animate-fade-up animate-delay-2">
            <div class="stat-number" style="font-size: 2.5rem;">✦</div>
            <div class="stat-label">Доверие клиентов</div>
            <small style="color: var(--gray-400);">Более 1000 довольных клиентов</small>
        </div>
    </div>
</div>

<?php if (!empty($reviews)): ?>
    <?php foreach($reviews as $index => $review): ?>
    <div class="review-card animate-fade-up" style="animation-delay: <?php echo $index * 0.08; ?>s;">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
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
        <p class="review-text"><?php echo htmlspecialchars($review['text']); ?></p>
        <span class="date"><?php echo date('d.m.Y в H:i', strtotime($review['created_at'])); ?></span>
    </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="alert alert-info text-center p-4" style="border: 1px solid var(--gray-200);">
        <h5 style="font-weight: 700;">Пока нет отзывов</h5>
        <p class="mb-0" style="color: var(--gray-500);">Будьте первым, кто оставит отзыв о нашем сервисе!</p>
    </div>
<?php endif; ?>

<div class="mt-5 animate-fade-up">
    <div class="card" style="border: 1px solid var(--gray-200);">
        <div class="card-header" style="background: var(--gray-100); border-bottom: 1px solid var(--gray-200);">
            <h4 class="mb-0" style="color: var(--black); font-weight: 700;">Оставить отзыв</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="author" class="form-label">Ваше имя</label>
                        <input type="text" class="form-control" id="author" name="author" 
                               placeholder="Введите ваше имя" required>
                    </div>
                    <div class="col-md-6">
                        <label for="rating" class="form-label">Оценка</label>
                        <select class="form-select" id="rating" name="rating" required>
                            <option value="5">5 — Отлично</option>
                            <option value="4">4 — Хорошо</option>
                            <option value="3">3 — Средне</option>
                            <option value="2">2 — Плохо</option>
                            <option value="1">1 — Ужасно</option>
                        </select>
                    </div>
                </div>
                <div class="mt-3">
                    <label for="text" class="form-label">Ваш отзыв</label>
                    <textarea class="form-control" id="text" name="text" rows="4" 
                              placeholder="Расскажите о вашем опыте посещения автосервиса..." required></textarea>
                </div>
                <button type="submit" name="add_review" class="btn btn-primary mt-3">
                    Отправить отзыв
                </button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>