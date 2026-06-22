<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';

if (isset($_SESSION['client_logged_in']) && $_SESSION['client_logged_in'] === true) {
    header('Location: cabinet.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = 'Пожалуйста, заполните все поля';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM clients WHERE email = ?");
        $stmt->execute([$email]);
        $client = $stmt->fetch();
        
        if ($client && password_verify($password, $client['password'])) {
            $_SESSION['client_logged_in'] = true;
            $_SESSION['client_id'] = $client['id'];
            $_SESSION['client_name'] = $client['full_name'];
            $_SESSION['client_email'] = $client['email'];
            header('Location: cabinet.php');
            exit;
        } else {
            $error = 'Неверный email или пароль';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход в личный кабинет</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/autoservice-p42/css/style.css">
</head>
<body style="background: var(--gray-100);">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card" style="border: 2px solid var(--black);">
                    <div class="card-header" style="background: var(--yellow); border-bottom: 2px solid var(--black);">
                        <h4 class="mb-0" style="color: var(--black); font-weight: 700;">Вход в личный кабинет</h4>
                    </div>
                    <div class="card-body">
                        <p style="color: var(--gray-500);">Войдите, чтобы отслеживать статус ремонта</p>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" placeholder="ivan@mail.ru" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Пароль</label>
                                <input type="password" class="form-control" name="password" placeholder="Введите пароль" required>
                            </div>
                            <button type="submit" class="btn btn-primary" style="width: 100%;">Войти</button>
                        </form>
                        
                        <div class="text-center mt-3">
                            <small style="color: var(--gray-400);">Нет аккаунта? <a href="register.php" style="color: var(--yellow); font-weight: 600;">Зарегистрироваться</a></small>
                        </div>
                        <div class="text-center mt-2">
                            <a href="/autoservice-p42/index.php" style="color: var(--gray-400); font-size: 0.85rem;">← Вернуться на сайт</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>