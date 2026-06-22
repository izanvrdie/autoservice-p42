<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_service'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = (float)$_POST['price'];
    
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image = uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $image);
    }
    
    $stmt = $pdo->prepare("INSERT INTO services (title, description, price, image) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$title, $description, $price, $image])) {
        $success = 'Услуга успешно добавлена!';
    }
}

if (isset($_GET['delete_service'])) {
    $id = (int)$_GET['delete_service'];
    $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success = 'Услуга удалена!';
    }
}

if (isset($_GET['approve_review'])) {
    $id = (int)$_GET['approve_review'];
    $stmt = $pdo->prepare("UPDATE reviews SET is_approved = TRUE WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success = 'Отзыв одобрен!';
    }
}

if (isset($_GET['delete_review'])) {
    $id = (int)$_GET['delete_review'];
    $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success = 'Отзыв удален!';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['repair_status']) && isset($_POST['consultation_id'])) {
    $id = (int)$_POST['consultation_id'];
    $status = $_POST['repair_status'];
    $stmt = $pdo->prepare("UPDATE consultations SET repair_status = ? WHERE id = ?");
    if ($stmt->execute([$status, $id])) {
        $success = 'Статус заявки обновлен!';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment_admin']) && isset($_POST['consultation_id'])) {
    $id = (int)$_POST['consultation_id'];
    $comment = trim($_POST['comment_admin']);
    $stmt = $pdo->prepare("UPDATE consultations SET comment_admin = ? WHERE id = ?");
    if ($stmt->execute([$comment, $id])) {
        $success = 'Комментарий добавлен!';
    }
}

if (isset($_GET['delete_consultation'])) {
    $id = (int)$_GET['delete_consultation'];
    $stmt = $pdo->prepare("DELETE FROM consultations WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success = 'Заявка удалена!';
    }
}

$services = $pdo->query("SELECT * FROM services ORDER BY created_at DESC")->fetchAll();
$reviews = $pdo->query("SELECT * FROM reviews ORDER BY created_at DESC")->fetchAll();
$consultations = $pdo->query("SELECT * FROM consultations ORDER BY created_at DESC")->fetchAll();
$newConsultationsCount = $pdo->query("SELECT COUNT(*) FROM consultations WHERE status = 'new'")->fetchColumn();

$statuses = [
    'new' => ['label' => 'Новая', 'color' => 'badge-warning'],
    'diagnostics' => ['label' => 'Диагностика', 'color' => 'badge-info'],
    'waiting_parts' => ['label' => 'Ожидание', 'color' => 'badge-info'],
    'repair' => ['label' => 'Ремонт', 'color' => 'badge-primary'],
    'ready' => ['label' => 'Готов', 'color' => 'badge-success'],
    'completed' => ['label' => 'Завершен', 'color' => 'badge-success'],
    'canceled' => ['label' => 'Отменен', 'color' => 'badge-danger']
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель — Авто-сервис П42</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --yellow: #FFD700;
            --yellow-gradient: linear-gradient(135deg, #FFD700 0%, #F5C800 100%);
            --black: #0A0A0A;
            --gray-100: #F8F8FA;
            --gray-200: #E8E8EC;
            --gray-500: #8E8E98;
            --shadow-md: 0 8px 32px rgba(0, 0, 0, 0.08);
            --shadow-glow: 0 8px 40px rgba(255, 215, 0, 0.25);
            --radius-lg: 24px;
            --radius-md: 16px;
            --transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--gray-100);
            color: var(--black);
            -webkit-font-smoothing: antialiased;
        }
        
        .admin-header {
            background: var(--yellow);
            padding: 16px 0;
            border-bottom: 3px solid var(--black);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .admin-header .brand {
            font-weight: 800;
            font-size: 1.3rem;
            color: var(--black);
        }
        
        .admin-header .brand span {
            font-weight: 300;
        }
        
        .admin-header .user-info {
            color: var(--black);
            font-weight: 500;
        }
        
        .admin-card {
            background: var(--white);
            border-radius: var(--radius-md);
            border: 1px solid var(--gray-200);
            box-shadow: var(--shadow-md);
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .admin-card .card-header {
            background: var(--gray-100);
            border-bottom: 1px solid var(--gray-200);
            padding: 16px 24px;
            font-weight: 700;
            color: var(--black);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .admin-card .card-body {
            padding: 24px;
        }
        
        .table-admin thead th {
            background: var(--black);
            color: var(--yellow);
            border-bottom: none;
            font-weight: 600;
            padding: 12px 16px;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .table-admin tbody td {
            padding: 12px 16px;
            vertical-align: middle;
        }
        
        .table-admin tbody tr:hover {
            background: var(--gray-100);
        }
        
        .btn-admin {
            font-weight: 600;
            padding: 10px 28px;
            border-radius: 50px;
            transition: var(--transition);
            font-size: 0.9rem;
            border: none;
            cursor: pointer;
            display: inline-block;
            text-align: center;
            text-decoration: none;
        }
        
        .btn-admin-primary {
            background: var(--yellow);
            color: var(--black);
        }
        
        .btn-admin-primary:hover {
            background: var(--black);
            color: var(--yellow);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        
        .btn-admin-success {
            background: var(--yellow);
            color: var(--black);
        }
        
        .btn-admin-success:hover {
            background: var(--black);
            color: var(--yellow);
            transform: translateY(-2px);
        }
        
        .btn-admin-warning {
            background: var(--yellow);
            color: var(--black);
        }
        
        .btn-admin-warning:hover {
            background: var(--black);
            color: var(--yellow);
            transform: translateY(-2px);
        }
        
        .btn-admin-danger {
            background: #EF4444;
            color: white;
        }
        
        .btn-admin-danger:hover {
            background: #DC2626;
            color: white;
            transform: translateY(-2px);
        }
        
        .btn-admin-sm {
            padding: 6px 16px;
            font-size: 0.8rem;
        }
        
        .btn-refresh {
            background: var(--yellow);
            color: var(--black);
            border: 2px solid var(--black);
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .btn-refresh:hover {
            background: var(--black);
            color: var(--yellow);
            transform: translateY(-2px);
        }
        
        .form-control-admin {
            border: 2px solid var(--gray-200);
            border-radius: var(--radius-sm);
            padding: 12px 16px;
            font-size: 0.95rem;
            transition: var(--transition);
            width: 100%;
        }
        
        .form-control-admin:focus {
            border-color: var(--yellow);
            box-shadow: 0 0 0 4px rgba(255, 215, 0, 0.1);
            outline: none;
        }
        
        .form-label-admin {
            font-weight: 600;
            color: var(--black);
            margin-bottom: 4px;
            font-size: 0.9rem;
            display: block;
        }
        
        .badge-status {
            padding: 4px 14px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.75rem;
            display: inline-block;
            white-space: nowrap;
        }
        
        .badge-new { background: #FEF3C7; color: #92400E; border: 1px solid #F59E0B; }
        .badge-info { background: #DBEAFE; color: #1E40AF; border: 1px solid #3B82F6; }
        .badge-primary { background: #E0E7FF; color: #3730A3; border: 1px solid #6366F1; }
        .badge-success { background: #D1FAE5; color: #065F46; border: 1px solid #10B981; }
        .badge-danger { background: #FEE2E2; color: #991B1B; border: 1px solid #EF4444; }
        
        .notification-badge {
            background: #EF4444;
            color: white;
            border-radius: 50%;
            padding: 2px 8px;
            font-size: 0.7rem;
            font-weight: 700;
            margin-left: 8px;
        }
        
        .review-item {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-md);
            padding: 20px;
            margin-bottom: 16px;
            transition: var(--transition);
        }
        
        .review-item:hover {
            border-color: var(--yellow);
            box-shadow: var(--shadow-md);
        }
        
        .review-item .author {
            font-weight: 700;
            color: var(--black);
        }
        
        .review-item .date {
            color: var(--gray-500);
            font-size: 0.85rem;
        }
        
        .review-item .rating {
            color: var(--yellow);
            font-size: 1rem;
            letter-spacing: 2px;
        }
        
        .review-item .review-text {
            color: var(--black);
            line-height: 1.7;
            margin-top: 8px;
        }
        
        .alert {
            border-radius: var(--radius-md);
            border: none;
            padding: 16px 24px;
        }
        
        .alert-success {
            background: #F0FDF4;
            color: #065F46;
            border-left: 4px solid #10B981;
        }
        
        .form-select-sm {
            font-size: 0.75rem;
            padding: 4px 8px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--gray-200);
        }
        
        .status-column {
            min-width: 110px;
        }
        
        @media (max-width: 768px) {
            .admin-header .brand {
                font-size: 1rem;
            }
            
            .admin-card .card-body {
                padding: 16px;
            }
            
            .table-admin {
                font-size: 0.85rem;
            }
            
            .table-admin thead th,
            .table-admin tbody td {
                padding: 8px 10px;
            }
            
            .status-column {
                min-width: 90px;
            }
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div class="brand">П<span>42</span> — Админ-панель</div>
                <div class="d-flex align-items-center gap-3">
                    <button onclick="location.reload()" class="btn-refresh">⟳ Обновить</button>
                    <span class="user-info">Привет, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                    <a href="logout.php" class="btn-admin btn-admin-danger btn-admin-sm">Выйти</a>
                </div>
            </div>
        </div>
    </header>
    
    <main class="container py-4">
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="row g-4">
            <div class="col-12">
                <div class="admin-card">
                    <div class="card-header">
                        <span>Заявки на консультацию</span>
                        <?php if ($newConsultationsCount > 0): ?>
                            <span class="notification-badge"><?php echo $newConsultationsCount; ?> новых</span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body" style="padding: 0; overflow-x: auto;">
                        <?php if (count($consultations) > 0): ?>
                            <table class="table table-admin table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Клиент</th>
                                        <th>Телефон</th>
                                        <th>Услуга</th>
                                        <th>Дата/Время</th>
                                        <th class="status-column">Статус</th>
                                        <th style="width: 280px;">Действия</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($consultations as $c): 
                                        $car_display = $c['car_model'] ?? '';
                                        if ($c['car_id']) {
                                            $stmt_car = $pdo->prepare("SELECT brand, model FROM client_cars WHERE id = ?");
                                            $stmt_car->execute([$c['car_id']]);
                                            $car_data = $stmt_car->fetch();
                                            if ($car_data) {
                                                $car_display = $car_data['brand'] . ' ' . $car_data['model'];
                                            }
                                        }
                                    ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo htmlspecialchars($c['client_name']); ?></strong>
                                            <br><small style="color: var(--gray-500);"><?php echo htmlspecialchars($c['client_email']); ?></small>
                                        </td>
                                        <td><?php echo htmlspecialchars($c['client_phone']); ?></td>
                                        <td><?php echo htmlspecialchars($c['service_name'] ?: 'Не указана'); ?></td>
                                        <td>
                                            <?php echo date('d.m.Y', strtotime($c['appointment_date'])); ?>
                                            <br><small style="color: var(--gray-500);"><?php echo $c['appointment_time']; ?></small>
                                        </td>
                                        <td class="status-column">
                                            <span class="badge-status <?php echo $statuses[$c['repair_status']]['color'] ?? 'badge-new'; ?>">
                                                <?php echo $statuses[$c['repair_status']]['label'] ?? $c['repair_status']; ?>
                                            </span>
                                            <?php if ($c['comment_admin']): ?>
                                                <br><small style="color: var(--gray-500);">💬 <?php echo htmlspecialchars(substr($c['comment_admin'], 0, 20)) . (strlen($c['comment_admin']) > 20 ? '...' : ''); ?></small>
                                            <?php endif; ?>
                                            <?php if ($car_display): ?>
                                                <br><small style="color: var(--gray-500);">🚗 <?php echo htmlspecialchars($car_display); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1 flex-wrap align-items-center">
                                                <form method="POST" style="display: inline-block;">
                                                    <input type="hidden" name="consultation_id" value="<?php echo $c['id']; ?>">
                                                    <select name="repair_status" class="form-select form-select-sm" style="width: 140px; display: inline-block; font-size: 0.75rem;" onchange="this.form.submit()">
                                                        <option value="new" <?php echo $c['repair_status'] == 'new' ? 'selected' : ''; ?>>Новая</option>
                                                        <option value="diagnostics" <?php echo $c['repair_status'] == 'diagnostics' ? 'selected' : ''; ?>>Диагностика</option>
                                                        <option value="waiting_parts" <?php echo $c['repair_status'] == 'waiting_parts' ? 'selected' : ''; ?>>Ожидание</option>
                                                        <option value="repair" <?php echo $c['repair_status'] == 'repair' ? 'selected' : ''; ?>>Ремонт</option>
                                                        <option value="ready" <?php echo $c['repair_status'] == 'ready' ? 'selected' : ''; ?>>Готов</option>
                                                        <option value="completed" <?php echo $c['repair_status'] == 'completed' ? 'selected' : ''; ?>>Завершен</option>
                                                        <option value="canceled" <?php echo $c['repair_status'] == 'canceled' ? 'selected' : ''; ?>>Отменен</option>
                                                    </select>
                                                </form>
                                                
                                                <button class="btn-admin btn-admin-primary btn-admin-sm" onclick="openCommentModal(<?php echo $c['id']; ?>, '<?php echo htmlspecialchars(addslashes($c['comment_admin'] ?? '')); ?>')">
                                                    💬
                                                </button>
                                                
                                                <a href="?delete_consultation=<?php echo $c['id']; ?>" class="btn-admin btn-admin-danger btn-admin-sm" onclick="return confirm('Удалить заявку?')">✕</a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p class="text-center text-muted py-4">Нет заявок</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="admin-card">
                    <div class="card-header">
                        <span>Добавить услугу</span>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label-admin">Название</label>
                                <input type="text" class="form-control-admin" name="title" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label-admin">Описание</label>
                                <textarea class="form-control-admin" name="description" rows="3" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label-admin">Цена (₽)</label>
                                <input type="number" class="form-control-admin" name="price" step="0.01" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label-admin">Изображение</label>
                                <input type="file" class="form-control-admin" name="image" accept="image/*">
                            </div>
                            <button type="submit" name="add_service" class="btn-admin btn-admin-primary">
                                Добавить услугу
                            </button>
                        </form>
                    </div>
                </div>
                
                <div class="admin-card">
                    <div class="card-header">
                        <span>Список услуг</span>
                    </div>
                    <div class="card-body" style="padding: 0; overflow-x: auto;">
                        <table class="table table-admin table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Название</th>
                                    <th>Цена</th>
                                    <th style="width: 100px;">Действие</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($services) > 0): ?>
                                    <?php foreach($services as $service): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($service['title']); ?></td>
                                        <td><?php echo number_format($service['price'], 0, ',', ' '); ?> ₽</td>
                                        <td>
                                            <a href="?delete_service=<?php echo $service['id']; ?>" 
                                               class="btn-admin btn-admin-danger btn-admin-sm"
                                               onclick="return confirm('Удалить эту услугу?')">
                                                Удалить
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">Услуги не добавлены</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="admin-card">
                    <div class="card-header">
                        <span>Модерация отзывов</span>
                    </div>
                    <div class="card-body">
                        <?php if (count($reviews) > 0): ?>
                            <?php foreach($reviews as $review): ?>
                            <div class="review-item">
                                <div class="d-flex justify-content-between align-items-start flex-wrap">
                                    <div>
                                        <span class="author"><?php echo htmlspecialchars($review['author']); ?></span>
                                        <span class="rating ms-2">
                                            <?php for($i = 1; $i <= 5; $i++): ?>
                                                <?php if($i <= $review['rating']): ?>
                                                    <span style="color: var(--yellow);">★</span>
                                                <?php else: ?>
                                                    <span style="color: var(--gray-200);">★</span>
                                                <?php endif; ?>
                                            <?php endfor; ?>
                                        </span>
                                    </div>
                                    <div>
                                        <?php if($review['is_approved']): ?>
                                            <span class="badge-status badge-success">Одобрен</span>
                                        <?php else: ?>
                                            <span class="badge-status badge-new">На модерации</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <p class="review-text"><?php echo htmlspecialchars($review['text']); ?></p>
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <span class="date"><?php echo date('d.m.Y H:i', strtotime($review['created_at'])); ?></span>
                                    <div class="d-flex gap-2">
                                        <?php if(!$review['is_approved']): ?>
                                            <a href="?approve_review=<?php echo $review['id']; ?>" 
                                               class="btn-admin btn-admin-success btn-admin-sm">
                                                Одобрить
                                            </a>
                                        <?php endif; ?>
                                        <a href="?delete_review=<?php echo $review['id']; ?>" 
                                           class="btn-admin btn-admin-danger btn-admin-sm"
                                           onclick="return confirm('Удалить этот отзыв?')">
                                            Удалить
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-center text-muted py-4">Нет отзывов для модерации</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <div class="modal fade" id="commentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header" style="background: var(--yellow); border-bottom: 2px solid var(--black);">
                        <h5 class="modal-title" style="font-weight: 700; color: var(--black);">Комментарий для клиента</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="consultation_id" id="comment_consultation_id">
                        <div class="mb-3">
                            <label class="form-label">Текст комментария</label>
                            <textarea class="form-control" name="comment_admin" id="comment_text" rows="4" placeholder="Напишите комментарий для клиента о статусе его заявки..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                        <button type="submit" class="btn btn-primary">Сохранить комментарий</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function openCommentModal(id, comment) {
            document.getElementById('comment_consultation_id').value = id;
            document.getElementById('comment_text').value = comment || '';
            new bootstrap.Modal(document.getElementById('commentModal')).show();
        }
    </script>
</body>
</html>