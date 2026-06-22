<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';

$response = ['success' => false, 'message' => ''];

try {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $service_id = isset($data['service_id']) ? (int)$data['service_id'] : null;
    $service_name = trim($data['service_name'] ?? '');
    $client_id = isset($data['client_id']) && $data['client_id'] ? (int)$data['client_id'] : null;
    $client_name = trim($data['client_name'] ?? '');
    $client_phone = trim($data['client_phone'] ?? '');
    $client_email = trim($data['client_email'] ?? '');
    $appointment_date = $data['appointment_date'] ?? '';
    $appointment_time = $data['appointment_time'] ?? '';
    $car_id = isset($data['car_id']) && $data['car_id'] > 0 ? (int)$data['car_id'] : null;
    $car_model = trim($data['car_model'] ?? '');
    $comment = trim($data['comment'] ?? '');
    
    if (empty($client_name) || empty($client_phone) || empty($client_email) || empty($appointment_date) || empty($appointment_time)) {
        $response['message'] = 'Заполните все обязательные поля';
        echo json_encode($response);
        exit;
    }

    if ($car_id) {
        $stmt = $pdo->prepare("SELECT brand, model FROM client_cars WHERE id = ? AND client_id = ?");
        $stmt->execute([$car_id, $client_id]);
        $car = $stmt->fetch();
        if ($car) {
            $car_model = $car['brand'] . ' ' . $car['model'];
        }
    }
    
    $stmt = $pdo->prepare("
        INSERT INTO consultations (service_id, service_name, client_id, client_name, client_phone, client_email, appointment_date, appointment_time, car_id, car_model, comment, status, repair_status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'new', 'new')
    ");
    
    $result = $stmt->execute([
        $service_id,
        $service_name,
        $client_id,
        $client_name,
        $client_phone,
        $client_email,
        $appointment_date,
        $appointment_time,
        $car_id,
        $car_model,
        $comment
    ]);
    
    if ($result) {
        $response['success'] = true;
        $response['message'] = 'Заявка успешно отправлена!';
        $response['id'] = $pdo->lastInsertId();
    } else {
        $response['message'] = 'Ошибка сохранения заявки';
    }
    
} catch (PDOException $e) {
    $response['message'] = 'Ошибка базы данных: ' . $e->getMessage();
} catch (Exception $e) {
    $response['message'] = 'Ошибка: ' . $e->getMessage();
}

echo json_encode($response);
?>