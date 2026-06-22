<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['client_logged_in']) || $_SESSION['client_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$client_id = $_SESSION['client_id'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $brand = trim($_POST['brand']);
    $model = trim($_POST['model']);
    $year = !empty($_POST['year']) ? (int)$_POST['year'] : null;
    $license_plate = trim($_POST['license_plate']);
    $vin = trim($_POST['vin']);
    $is_default = isset($_POST['is_default']) ? 1 : 0;

    if (!empty($brand) && !empty($model)) {
        if ($is_default) {
            $stmt = $pdo->prepare("UPDATE client_cars SET is_default = 0 WHERE client_id = ?");
            $stmt->execute([$client_id]);
        }

        $stmt = $pdo->prepare("INSERT INTO client_cars (client_id, brand, model, year, license_plate, vin, is_default) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$client_id, $brand, $model, $year, $license_plate, $vin, $is_default])) {
            $message = '<div class="alert alert-success">Автомобиль добавлен!</div>';
        } else {
            $message = '<div class="alert alert-danger">Ошибка добавления!</div>';
        }
    } else {
        $message = '<div class="alert alert-danger">Заполните марку и модель!</div>';
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM client_cars WHERE id = ? AND client_id = ?");
    if ($stmt->execute([$id, $client_id])) {
        header('Location: cars.php');
        exit;
    }
}

if (isset($_GET['default'])) {
    $id = (int)$_GET['default'];
    $stmt = $pdo->prepare("UPDATE client_cars SET is_default = 0 WHERE client_id = ?");
    $stmt->execute([$client_id]);
    $stmt = $pdo->prepare("UPDATE client_cars SET is_default = 1 WHERE id = ? AND client_id = ?");
    $stmt->execute([$id, $client_id]);
    header('Location: cars.php');
    exit;
}

$cars = $pdo->prepare("SELECT * FROM client_cars WHERE client_id = ? ORDER BY is_default DESC, created_at DESC");
$cars->execute([$client_id]);
$cars = $cars->fetchAll();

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
</style>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="page-title" style="margin-bottom: 0;">Мои автомобили</h2>
    <button onclick="location.reload()" class="btn-refresh">⟳ Обновить</button>
</div>

<?php echo $message; ?>

<div class="row">
    <div class="col-md-6">
        <div class="card" style="border: 2px solid var(--black);">
            <div class="card-header" style="background: var(--yellow); border-bottom: 2px solid var(--black);">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0" style="font-weight: 700; color: var(--black);">Добавить автомобиль</h5>
                    <button onclick="location.reload()" class="btn-refresh" style="padding: 4px 12px; font-size: 0.7rem;">⟳</button>
                </div>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Марка *</label>
                            <input type="text" class="form-control" name="brand" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Модель *</label>
                            <input type="text" class="form-control" name="model" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Год</label>
                            <input type="number" class="form-control" name="year" min="1990" max="2026">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Госномер</label>
                            <input type="text" class="form-control" name="license_plate">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">VIN-код</label>
                            <input type="text" class="form-control" name="vin">
                        </div>
                        <div class="col-md-12">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" name="is_default" id="is_default">
                                <label class="form-check-label" for="is_default">Использовать по умолчанию</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary">Добавить</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card" style="border: 2px solid var(--black);">
            <div class="card-header" style="background: var(--yellow); border-bottom: 2px solid var(--black);">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0" style="font-weight: 700; color: var(--black);">Мои автомобили (<?php echo count($cars); ?>)</h5>
                    <button onclick="location.reload()" class="btn-refresh" style="padding: 4px 12px; font-size: 0.7rem;">⟳</button>
                </div>
            </div>
            <div class="card-body">
                <?php if (count($cars) > 0): ?>
                    <?php foreach($cars as $car): ?>
                    <div class="car-item" style="border: 1px solid var(--gray-200); border-radius: var(--radius-md); padding: 15px; margin-bottom: 12px; <?php echo $car['is_default'] ? 'border-left: 4px solid var(--yellow);' : ''; ?>">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong><?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?></strong>
                                <?php if($car['year']): ?>
                                    <span style="color: var(--gray-500);"><?php echo $car['year']; ?></span>
                                <?php endif; ?>
                                <?php if($car['is_default']): ?>
                                    <span class="badge-status" style="background: var(--yellow); color: var(--black); padding: 2px 10px; border-radius: 50px; font-size: 0.7rem; font-weight: 600;">Основной</span>
                                <?php endif; ?>
                                <br>
                                <?php if($car['license_plate']): ?>
                                    <small style="color: var(--gray-500);"><?php echo htmlspecialchars($car['license_plate']); ?></small>
                                <?php endif; ?>
                            </div>
                            <div class="d-flex gap-2">
                                <?php if(!$car['is_default']): ?>
                                    <a href="?default=<?php echo $car['id']; ?>" class="btn btn-sm" style="background: var(--yellow); color: var(--black);">Сделать основным</a>
                                <?php endif; ?>
                                <a href="?delete=<?php echo $car['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Удалить авто?')">Удалить</a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center text-muted py-3">У вас пока нет добавленных автомобилей</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<a href="cabinet.php" class="btn btn-outline-primary mt-3">← Вернуться в кабинет</a>

<?php include '../includes/footer.php'; ?>