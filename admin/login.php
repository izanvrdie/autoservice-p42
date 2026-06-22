<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/database.php';

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = 'Пожалуйста, заполните все поля';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_username'] = $user['username'];
            header('Location: index.php');
            exit;
        } else {
            $error = 'Неверное имя пользователя или пароль';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход в панель управления</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/autoservice-p42/css/style.css">
</head>
<body style="background: linear-gradient(135deg, #FFD700 0%, #1a1a1a 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px;">
    <div class="login-card" style="background: rgba(255,255,255,0.98); backdrop-filter: blur(20px); border-radius: 24px; box-shadow: 0 30px 80px rgba(0,0,0,0.18); padding: 48px 40px; max-width: 420px; width: 100%; border: 1px solid rgba(255,255,255,0.2);">
        <div class="login-header text-center mb-4">
            <div class="brand" style="background: var(--yellow-gradient); display: inline-block; padding: 10px 32px; border-radius: 50px; font-weight: 800; font-size: 0.75rem; color: var(--black); letter-spacing: 1px; text-transform: uppercase; box-shadow: var(--shadow-glow);">Панель управления</div>
            <h3 style="color: var(--black); font-weight: 800; margin-top: 16px; font-size: 1.5rem;">Авто-сервис &laquo;П42&raquo;</h3>
            <p style="color: var(--gray-500); font-size: 0.9rem; margin-top: 4px;">Войдите для управления сайтом</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="mb-3">
                <label for="username" class="form-label" style="font-weight: 600; color: var(--black); font-size: 0.9rem; margin-bottom: 6px;">Имя пользователя</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Введите логин" required autofocus style="border: 2px solid var(--gray-200); border-radius: var(--radius-sm); padding: 14px 18px; font-size: 0.95rem;">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label" style="font-weight: 600; color: var(--black); font-size: 0.9rem; margin-bottom: 6px;">Пароль</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Введите пароль" required style="border: 2px solid var(--gray-200); border-radius: var(--radius-sm); padding: 14px 18px; font-size: 0.95rem;">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; background: var(--yellow); color: var(--black); border: none; font-weight: 700; padding: 14px; border-radius: var(--radius-sm); font-size: 1rem;">Войти</button>
        </form>
        
        <a href="/autoservice-p42/index.php" class="back-link" style="display: block; text-align: center; margin-top: 20px; color: var(--gray-400); text-decoration: none; font-weight: 500; font-size: 0.9rem;">← Вернуться на сайт</a>
    </div>
</body>
</html>