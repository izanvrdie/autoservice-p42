<?php
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/database.php';
include 'includes/header.php';

$stmt = $pdo->query("SELECT * FROM services ORDER BY created_at DESC");
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

$userCars = [];
if (isset($_SESSION['client_logged_in']) && $_SESSION['client_logged_in'] === true) {
    $client_id = $_SESSION['client_id'];
    $stmt = $pdo->prepare("SELECT * FROM client_cars WHERE client_id = ? ORDER BY is_default DESC");
    $stmt->execute([$client_id]);
    $userCars = $stmt->fetchAll();
}
?>

<h2 class="page-title">Наши услуги</h2>

<div class="row g-4">
    <?php if (count($services) > 0): ?>
        <?php foreach($services as $index => $service): ?>
        <div class="col-md-4">
            <div class="card h-100 animate-fade-up service-card" style="animation-delay: <?php echo ($index + 1) * 0.08; ?>s; cursor: pointer;" 
                 onclick="openModal(<?php echo $service['id']; ?>, '<?php echo htmlspecialchars($service['title']); ?>')">
                <?php if($service['image']): ?>
                    <img src="uploads/<?php echo htmlspecialchars($service['image']); ?>" 
                         class="card-img-top" alt="<?php echo htmlspecialchars($service['title']); ?>">
                <?php else: ?>
                    <div class="card-img-top d-flex align-items-center justify-content-center" 
                         style="background: var(--gray-100); font-size: 3rem; font-weight: 300; color: var(--gray-400);">
                        ⚙
                    </div>
                <?php endif; ?>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?php echo htmlspecialchars($service['title']); ?></h5>
                    <p class="card-text flex-grow-1"><?php echo htmlspecialchars($service['description']); ?></p>
                    <div class="text-center mt-3">
                        <span class="service-price">
                            от <?php echo number_format($service['price'], 0, ',', ' '); ?> ₽
                        </span>
                    </div>
                    <div class="text-center mt-2">
                        <small style="color: var(--gray-400); font-size: 0.75rem;">* цена зависит от сложности</small>
                    </div>
                </div>
                <div class="card-footer" style="background: transparent; border-top: 1px solid var(--gray-200); padding: 16px 24px;">
                    <button class="btn-book" onclick="event.stopPropagation(); openModal(<?php echo $service['id']; ?>, '<?php echo htmlspecialchars($service['title']); ?>')">
                        Записаться на консультацию
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-warning text-center p-5">
                <h5 style="font-weight: 700;">Услуги временно не добавлены</h5>
                <p class="mb-0" style="color: var(--gray-500);">Скоро мы добавим список наших услуг.</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<div class="row mt-5 g-4">
    <div class="col-12">
        <h4 class="text-center page-title" style="text-align: center !important; font-size: 1.5rem;">
            Почему выбирают нас
        </h4>
    </div>
    <?php 
    $features = [
        ['icon' => '🔧', 'title' => 'Профессионализм'],
        ['icon' => '💰', 'title' => 'Честные цены'],
        ['icon' => '⏱', 'title' => 'Быстрое выполнение'],
        ['icon' => '🤝', 'title' => 'Индивидуальный подход']
    ];
    foreach($features as $index => $feature): 
    ?>
    <div class="col-md-3 col-6 text-center animate-fade-up" style="animation-delay: <?php echo $index * 0.1; ?>s;">
        <div style="background: var(--yellow-gradient); border-radius: 50%; width: 64px; height: 64px; line-height: 64px; margin: 0 auto; font-size: 1.5rem; box-shadow: var(--shadow-glow);">
            <?php echo $feature['icon']; ?>
        </div>
        <p class="mt-3 fw-bold" style="font-size: 0.95rem;"><?php echo $feature['title']; ?></p>
    </div>
    <?php endforeach; ?>
</div>

<div class="modal-overlay" id="authModal">
    <div class="modal-content" style="max-width: 420px;">
        <div class="modal-header">
            <h4>Требуется авторизация</h4>
            <button class="modal-close" onclick="closeAuthModal()">&times;</button>
        </div>
        <div class="modal-body" style="text-align: center; padding: 30px 28px;">
            <div style="font-size: 4rem; margin-bottom: 16px;">🔒</div>
            <h4 style="font-weight: 700; color: var(--black); margin-bottom: 12px;">Войдите в профиль</h4>
            <p style="color: var(--gray-500); margin-bottom: 24px;">
                Для записи на консультацию необходимо авторизоваться.
            </p>
            <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
                <a href="/autoservice-p42/client/login.php" class="btn btn-primary" style="min-width: 140px;">Войти</a>
                <a href="/autoservice-p42/client/register.php" class="btn btn-outline-primary" style="min-width: 140px;">Зарегистрироваться</a>
            </div>
        </div>
    </div>
</div>

<div class="modal-overlay" id="consultationModal">
    <div class="modal-content">
        <div class="modal-header">
            <h4>Запись на консультацию</h4>
            <button class="modal-close" onclick="closeModal()">&times;</button>
        </div>
        <div class="modal-body">
            <p style="color: var(--gray-500); margin-bottom: 20px;">
                Заполните форму, и мы свяжемся с вами в ближайшее время.
            </p>
            
            <form id="consultationForm" onsubmit="submitForm(event)">
                <input type="hidden" name="service_id" id="service_id">
                <input type="hidden" name="service_name" id="service_name">
                <input type="hidden" name="client_id" id="client_id" value="<?php echo $_SESSION['client_id'] ?? ''; ?>">
                
                <div class="form-group">
                    <label class="form-label">Ваше имя *</label>
                    <input type="text" class="form-control" id="client_name" placeholder="Иван Петров" required value="<?php echo $_SESSION['client_name'] ?? ''; ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Номер телефона *</label>
                    <input type="tel" class="form-control" id="client_phone" placeholder="+7 (999) 123-45-67" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Email *</label>
                    <input type="email" class="form-control" id="client_email" placeholder="ivan@mail.ru" required value="<?php echo $_SESSION['client_email'] ?? ''; ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Услуга</label>
                    <input type="text" class="form-control" id="selected_service" readonly style="background: var(--gray-100);">
                </div>

                <div class="form-group">
                    <label class="form-label">Автомобиль</label>
                    <select class="form-control" id="car_id">
                        <option value="">Выберите автомобиль</option>
                        <?php foreach($userCars as $car): ?>
                            <option value="<?php echo $car['id']; ?>" <?php echo $car['is_default'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($car['brand'] . ' ' . $car['model'] . ($car['license_plate'] ? ' (' . $car['license_plate'] . ')' : '')); ?>
                            </option>
                        <?php endforeach; ?>
                        <option value="new">+ Добавить новый автомобиль</option>
                    </select>
                </div>
                
                <div class="form-group" id="newCarFields" style="display: none;">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label">Марка</label>
                            <input type="text" class="form-control" id="new_brand" placeholder="Toyota">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Модель</label>
                            <input type="text" class="form-control" id="new_model" placeholder="Camry">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Год</label>
                            <input type="number" class="form-control" id="new_year" placeholder="2020">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Госномер</label>
                            <input type="text" class="form-control" id="new_license_plate" placeholder="А123ВС">
                        </div>
                    </div>
                </div>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Дата *</label>
                            <input type="date" class="form-control" id="client_date" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Время *</label>
                            <input type="time" class="form-control" id="client_time" required>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Комментарий (необязательно)</label>
                    <textarea class="form-control" id="client_comment" rows="3" placeholder="Дополнительная информация..."></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;" id="submitBtn">
                    Отправить заявку
                </button>
            </form>
            
            <div id="formSuccess" style="display: none; text-align: center; padding: 20px;">
                <div style="font-size: 3rem; margin-bottom: 10px;">✅</div>
                <h4 style="color: #065F46;">Заявка отправлена!</h4>
                <p style="color: var(--gray-500);">Мы свяжемся с вами в ближайшее время.</p>
                <button class="btn btn-primary" onclick="closeModal()">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<style>
.modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    z-index: 9999;
    justify-content: center;
    align-items: center;
    animation: fadeIn 0.3s ease-out;
}

.modal-overlay.active {
    display: flex;
}

.modal-content {
    background: var(--white);
    border-radius: var(--radius-lg);
    max-width: 560px;
    width: 90%;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: var(--shadow-xl);
    animation: scaleIn 0.3s ease-out;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 24px 28px 16px;
    border-bottom: 1px solid var(--gray-200);
}

.modal-header h4 {
    font-weight: 800;
    color: var(--black);
    margin: 0;
}

.modal-close {
    background: none;
    border: none;
    font-size: 2rem;
    line-height: 1;
    color: var(--gray-400);
    cursor: pointer;
    transition: var(--transition);
    padding: 0 8px;
}

.modal-close:hover {
    color: var(--black);
    transform: rotate(90deg);
}

.modal-body {
    padding: 24px 28px 28px;
}

.form-group {
    margin-bottom: 16px;
}

.form-group .form-label {
    font-weight: 600;
    color: var(--black);
    margin-bottom: 4px;
    font-size: 0.9rem;
    display: block;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes scaleIn {
    from { opacity: 0; transform: scale(0.9); }
    to { opacity: 1; transform: scale(1); }
}
</style>

<script>
function openModal(serviceId, serviceName) {
    <?php if (!isset($_SESSION['client_logged_in']) || $_SESSION['client_logged_in'] !== true): ?>
        document.getElementById('authModal').classList.add('active');
        document.body.style.overflow = 'hidden';
        return;
    <?php endif; ?>
    
    document.getElementById('service_id').value = serviceId;
    document.getElementById('service_name').value = serviceName;
    document.getElementById('selected_service').value = serviceName;
    document.getElementById('consultationModal').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('consultationModal').classList.remove('active');
    document.getElementById('formSuccess').style.display = 'none';
    document.getElementById('consultationForm').style.display = 'block';
    document.getElementById('consultationForm').reset();
    document.body.style.overflow = 'auto';
}

function closeAuthModal() {
    document.getElementById('authModal').classList.remove('active');
    document.body.style.overflow = 'auto';
}

document.getElementById('authModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeAuthModal();
    }
});

document.getElementById('consultationModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});

document.getElementById('car_id').addEventListener('change', function() {
    const newCarFields = document.getElementById('newCarFields');
    if (this.value === 'new') {
        newCarFields.style.display = 'block';
    } else {
        newCarFields.style.display = 'none';
    }
});

function submitForm(e) {
    e.preventDefault();
    
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.textContent = 'Отправка...';
    
    let carId = document.getElementById('car_id').value;
    let carModel = '';
    
    if (carId === 'new') {
        carModel = document.getElementById('new_brand').value.trim() + ' ' + document.getElementById('new_model').value.trim();
        if (!carModel.trim()) {
            alert('Пожалуйста, заполните марку и модель автомобиля');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Отправить заявку';
            return;
        }
        carId = 0;
    }
    
    const data = {
        service_id: document.getElementById('service_id').value,
        service_name: document.getElementById('service_name').value,
        client_id: document.getElementById('client_id').value || null,
        client_name: document.getElementById('client_name').value.trim(),
        client_phone: document.getElementById('client_phone').value.trim(),
        client_email: document.getElementById('client_email').value.trim(),
        appointment_date: document.getElementById('client_date').value,
        appointment_time: document.getElementById('client_time').value,
        car_id: carId,
        car_model: carModel || '',
        comment: document.getElementById('client_comment').value.trim()
    };
    
    if (!data.client_name || !data.client_phone || !data.client_email || !data.appointment_date || !data.appointment_time) {
        alert('Пожалуйста, заполните все обязательные поля');
        submitBtn.disabled = false;
        submitBtn.textContent = 'Отправить заявку';
        return;
    }
    
    fetch('ajax/save_consultation.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            document.getElementById('consultationForm').style.display = 'none';
            document.getElementById('formSuccess').style.display = 'block';
        } else {
            alert('Ошибка: ' + result.message);
        }
    })
    .catch(error => {
        alert('Ошибка отправки. Попробуйте позже.');
        console.error('Error:', error);
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Отправить заявку';
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('client_date').setAttribute('min', today);
});
</script>

<?php include 'includes/footer.php'; ?>