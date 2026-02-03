<?php
session_start();

// Проверяем, была ли отправка формы
if(isset($_POST['submit'])) {

    // Загружаем фото в папку "uploads" (создать её в проекте)
    $uploadDir = "uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir);
    }

    $photoName = $_FILES['photo']['name'];
    $photoTmp = $_FILES['photo']['tmp_name'];
    $photoPath = $uploadDir . basename($photoName);

    move_uploaded_file($photoTmp, $photoPath);

    // Создаем массив с данными анкеты
    $anketa = [
        'name' => $_POST['name'],
        'photo' => $photoPath,
        'age' => $_POST['age'],
        'city' => $_POST['city'],
        'email' => $_POST['email'],
        'language' => $_POST['language'],
        'experience' => $_POST['experience']
    ];

    // Сохраняем анкету в сессии
    if(!isset($_SESSION['ankety'])) {
        $_SESSION['ankety'] = [];
    }
    $_SESSION['ankety'][] = $anketa;

    // Перенаправление обратно на главную страницу
    header("Location: index.php");
    exit;
}
?>
