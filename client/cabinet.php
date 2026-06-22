<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['client_logged_in']) || $_SESSION['client_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$client_id = $_SESSION['client_id'];

$stmt = $pdo->prepare("SELECT * FROM consultations WHERE client_id = ? ORDER BY created_at DESC");
$stmt->execute([$client_id]);
$requests = $stmt->fetchAll();

$stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
$stmt->execute([$client_id]);
$client = $stmt->fetch();

$stmt = $pdo->prepare("SELECT * FROM client_cars WHERE client_id = ?");
$stmt->execute([$client_id]);
$userCars = $stmt->fetchAll();

$carMap = [];
foreach ($userCars as $car) {
    $carMap[$car['id']] = $car['brand'] . ' ' . $car['model'];
}

$statuses = [
    'new' => ['label' => 'Новая заявка', 'color' => 'badge-warning'],
    'diagnostics' => ['label' => 'На диагностике', 'color' => 'badge-info'],
    'waiting_parts' => ['label' => 'Ожидание запчастей', 'color' => 'badge-info'],
    'repair' => ['label' => 'В ремонте', 'color' => 'badge-primary'],
    'ready' => ['label' => 'Готов к выдаче', 'color' => 'badge-success'],
    'completed' => ['label' => 'Завершен', 'color' => 'badge-success'],
    'canceled' => ['label' => 'Отменен', 'color' => 'badge-danger']
];

include '../includes/header.php';
?>

<style>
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

.badge-warning { background: #FEF3C7; color: #92400E; border: 1px solid #F59E0B; }
.badge-info { background: #DBEAFE; color: #1E40AF; border: 1px solid #3B82F6; }
.badge-primary { background: #E0E7FF; color: #3730A3; border: 1px solid #6366F1; }
.badge-success { background: #D1FAE5; color: #065F46; border: 1px solid #10B981; }
.badge-danger { background: #FEE2E2; color: #991B1B; border: 1px solid #EF4444; }
</style>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title" style="margin-bottom: 0;">Личный кабинет</h2>
    <button onclick="location.reload()" class="btn-refresh">⟳ Обновить</button>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card" style="border: 2px solid var(--black);">
            <div class="card-header" style="background: var(--yellow); border-bottom: 2px solid var(--black);">
                <h5 class="mb-0" style="font-weight: 700; color: var(--black);">Мои данные</h5>
            </div>
            <div class="card-body">
                <p><strong>ФИО:</strong> <?php echo htmlspecialchars($client['full_name']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($client['email']); ?></p>
                <p><strong>Телефон:</strong> <?php echo htmlspecialchars($client['phone'] ?? 'Не указан'); ?></p>
                <p><strong>Дата регистрации:</strong> <?php echo date('d.m.Y', strtotime($client['created_at'])); ?></p>
            </div>
        </div>
        
        <div class="card mt-3" style="border: 2px solid var(--black);">
            <div class="card-header" style="background: var(--yellow); border-bottom: 2px solid var(--black);">
                <h5 class="mb-0" style="font-weight: 700; color: var(--black);">Быстрый доступ</h5>
            </div>
            <div class="card-body">
                <a href="/autoservice-p42/services.php" class="btn btn-primary" style="width: 100%; margin-bottom: 8px;">Записаться на услугу</a>
                <a href="/autoservice-p42/reviews.php" class="btn btn-outline-primary" style="width: 100%; margin-bottom: 8px;">Оставить отзыв</a>
                <a href="cars.php" class="btn btn-outline-primary" style="width: 100%; margin-bottom: 8px;">Управление авто</a>
                <a href="logout.php" class="btn btn-danger" style="width: 100%; margin-top: 8px; background: var(--black); color: var(--yellow); border: 2px solid var(--black);">Выйти</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card" style="border: 2px solid var(--black);">
            <div class="card-header" style="background: var(--yellow); border-bottom: 2px solid var(--black);">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0" style="font-weight: 700; color: var(--black);">
                        Мои заявки (<?php echo count($requests); ?>)
                    </h5>
                    <button onclick="location.reload()" class="btn-refresh" style="padding: 4px 12px; font-size: 0.7rem;">⟳</button>
                </div>
            </div>
            <div class="card-body">
                <?php if (count($requests) > 0): ?>
                    <?php foreach($requests as $req): 
                        $car_display = $req['car_model'] ?? '';
                        if ($req['car_id'] && isset($carMap[$req['car_id']])) {
                            $car_display = $carMap[$req['car_id']];
                        }
                    ?>
                    <div class="request-card" style="border: 1px solid var(--gray-200); border-radius: var(--radius-md); padding: 20px; margin-bottom: 16px; transition: var(--transition);">
                        <div class="d-flex justify-content-between align-items-start flex-wrap">
                            <div>
                                <span style="font-weight: 700; color: var(--black);"><?php echo htmlspecialchars($req['service_name'] ?? 'Консультация'); ?></span>
                                <span class="badge-status <?php echo $statuses[$req['repair_status']]['color'] ?? 'badge-warning'; ?>" style="padding: 4px 14px; border-radius: 50px; font-weight: 600; font-size: 0.75rem;">
                                    <?php echo $statuses[$req['repair_status']]['label'] ?? $req['repair_status']; ?>
                                </span>
                            </div>
                            <span style="color: var(--gray-400); font-size: 0.85rem;"><?php echo date('d.m.Y', strtotime($req['created_at'])); ?></span>
                        </div>
                        
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <small style="color: var(--gray-500);">
                                    <strong>Дата записи:</strong> <?php echo date('d.m.Y', strtotime($req['appointment_date'])); ?>
                                    в <?php echo $req['appointment_time']; ?>
                                </small>
                            </div>
                            <div class="col-md-6">
                                <small style="color: var(--gray-500);">
                                    <strong>Авто:</strong> <?php echo htmlspecialchars($car_display ?: 'Не указан'); ?>
                                </small>
                            </div>
                        </div>
                        
                        <?php if ($req['comment_admin']): ?>
                        <div class="mt-2" style="background: var(--gray-100); padding: 10px; border-radius: var(--radius-sm);">
                            <small style="color: var(--gray-600);">
                                <strong>Комментарий мастера:</strong> <?php echo htmlspecialchars($req['comment_admin']); ?>
                            </small>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-4">
                        <p style="color: var(--gray-500);">У вас пока нет заявок</p>
                        <a href="/autoservice-p42/services.php" class="btn btn-primary">Записаться на услугу</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>