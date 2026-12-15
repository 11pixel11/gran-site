<?php
// Разрешаем только POST-запросы
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Метод не разрешен']);
    exit;
}

// Настройки
$to_email = 'info@i-gran.ru';
$from_email = 'noreply@i-gran.ru';
$site_name = 'Гран';

// Получаем данные из формы
$name = isset($_POST['Имя']) ? trim($_POST['Имя']) : '';
$company = isset($_POST['Компания']) ? trim($_POST['Компания']) : '';
$phone = isset($_POST['Телефон']) ? trim($_POST['Телефон']) : '';
$email = isset($_POST['Email']) ? trim($_POST['Email']) : '';
$message = isset($_POST['Сообщение']) ? trim($_POST['Сообщение']) : '';
$subject_line = isset($_POST['subject']) ? trim($_POST['subject']) : 'Заявка с сайта';

// Получаем товары из корзины (если есть)
$cart_items = isset($_POST['Товары в корзине']) ? trim($_POST['Товары в корзине']) : '';
$product_info = isset($_POST['Интересующий товар']) ? trim($_POST['Интересующий товар']) : '';

// Валидация обязательных полей
$errors = [];

if (empty($name)) {
    $errors[] = 'Не указано имя';
}

if (empty($phone)) {
    $errors[] = 'Не указан телефон';
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Некорректный email';
}

// Если есть ошибки — возвращаем их
if (!empty($errors)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Ошибки валидации',
        'errors' => $errors
    ]);
    exit;
}

// Формируем тело письма
$email_body = "Новая заявка с сайта {$site_name}\n";
$email_body .= "========================================\n\n";

if (!empty($product_info)) {
    $email_body .= "ИНТЕРЕСУЮЩИЙ ТОВАР:\n";
    $email_body .= $product_info . "\n\n";
}

if (!empty($cart_items)) {
    $email_body .= "ТОВАРЫ В КОРЗИНЕ:\n";
    $email_body .= $cart_items . "\n\n";
}

$email_body .= "КОНТАКТНЫЕ ДАННЫЕ:\n";
$email_body .= "Имя: {$name}\n";
if (!empty($company)) {
    $email_body .= "Компания: {$company}\n";
}
$email_body .= "Телефон: {$phone}\n";
$email_body .= "Email: {$email}\n";

if (!empty($message)) {
    $email_body .= "\nСООБЩЕНИЕ:\n{$message}\n";
}

$email_body .= "\n========================================\n";
$email_body .= "Отправлено: " . date('d.m.Y H:i:s') . "\n";
$email_body .= "IP: " . $_SERVER['REMOTE_ADDR'] . "\n";

// Заголовки письма
$headers = "From: {$from_email}\r\n";
$headers .= "Reply-To: {$email}\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

// Отправляем письмо
$mail_sent = mail($to_email, $subject_line, $email_body, $headers);

// Возвращаем результат
if ($mail_sent) {
    echo json_encode([
        'success' => true,
        'message' => 'Заявка успешно отправлена'
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Ошибка при отправке письма'
    ]);
}
?>