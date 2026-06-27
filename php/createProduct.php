<?php
require_once 'Server.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = intval($_POST['category_id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = intval($_POST['price'] ?? 0);

    // Функция валидации и загрузки изображения блюда на сервер
    function upload_image($file, $folder) {
        // Генерируем уникальное имя файла во избежание перезаписи
        $name = (string)uniqid() . '_' . $file['name'];
        move_uploaded_file($file['tmp_name'], "../" . $folder . "/" . $name);
        return $name;
    }

    // Проверяем, пришел ли файл картинки
    $image_url = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $image_url = upload_image($_FILES['image'], 'assets/product_Images');
    }

    if (!empty($name) && $price > 0 && $category_id > 0) {
        $dbInstance = new Database('Server.ini');
        $pdo = $dbInstance->connect();

        // Безопасная вставка новой позиции корейского меню в БД
        $query = $pdo->prepare("INSERT INTO dishes (category_id, name, description, price, image_url) 
                                VALUES (:category_id, :name, :description, :price, :image_url)");
        
        $query->execute([
            'category_id' => $category_id,
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'image_url' => $image_url
        ]);

        // Возврат флага успешного завершения операции
        echo 1;
        header("Location: ../control.php");
        exit();
    }
}
?>