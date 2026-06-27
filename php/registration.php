<?php
require_once 'Server.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = trim($_POST['phone'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $name = trim($_POST['name'] ?? '');

    if (!empty($phone) && !empty($password)) {
        $dbInstance = new Database('Server.ini');
        $pdo = $dbInstance->connect();

        // 1. Проверяем, нет ли уже пользователя с таким номером телефона
        $stmt = $pdo->prepare("SELECT id FROM users WHERE phone = :phone LIMIT 1");
        $stmt->execute(['phone' => $phone]);
        $existing_user = $stmt->fetch();

        if ($existing_user) {
            // Если дубликат найден — выводим сообщение о существовании записи
            $message = 'Пользователь с таким номером уже зарегистрирован!';
        } else {
            // 2. Безопасно хэшируем пароль перед вставкой в БД
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // 3. Создаем новую запись в таблице users
            $insert_stmt = $pdo->prepare("INSERT INTO users (phone, password, name, role) VALUES (:phone, :password, :name, 'client')");
            $insert_stmt->execute([
                'phone' => $phone,
                'password' => $hashed_password,
                'name' => $name
            ]);

            // Регистрация успешна — перенаправляем на главную страницу
            header("Location: ../index.php");
            exit();
        }
    } else {
        $message = 'Заполните обязательные поля формы.';
    }
}
?>