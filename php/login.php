<?php
require_once 'Server.php';

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Фильтрация входящих данных из полей формы
    $phone = trim($_POST['phone'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!empty($phone) && !empty($password)) {
        try {
            // Передаем относительный или полный путь к вашему ini-файлу
            $dbInstance = new Database('Server.ini');
            $pdo = $dbInstance->connect();

            // Подготовленный запрос исключает SQL-инъекции через поле ввода телефона
            $stmt = $pdo->prepare("SELECT id, phone, password, role FROM users WHERE phone = :phone LIMIT 1");
            $stmt->execute(['phone' => $phone]);
            $user = $stmt->fetch();

            // Безопасное сравнение хэшированного пароля
            if ($user && password_verify($password, $user['password'])) {
                // Пишем данные пользователя в сессию сервера
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_phone'] = $user['phone'];

                // Перенаправление в личный кабинет клиента
                header("Location: ../account.php");
                exit();
            } else {
                // Унифицированная ошибка (безопаснее не уточнять, неверный пароль или телефон)
                $error_message = 'Пользователя не существует или введен неверный пароль';
            }
        } catch (Exception $e) {
            $error_message = 'Системная ошибка обработки: ' . $e->getMessage();
        }
    } else {
        $error_message = 'Пожалуйста, заполните все поля формы.';
    }
}

// Если авторизация не удалась, возвращаем флаг ошибки обратно на интерфейс
$_SESSION['auth_error'] = $error_message;
header("Location: ../login_page.php");
exit();