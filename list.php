<?php
if(isset($_SESSION['ankety']) && count($_SESSION['ankety']) > 0) {
    echo "<h2>Список анкет:</h2>";
    foreach($_SESSION['ankety'] as $a) {
        echo "<div class='anketa'>";
        echo "<img src='{$a['photo']}' alt='Фото' width='100'><br>";
        echo "Имя: {$a['name']}<br>";
        echo "Возраст: {$a['age']}<br>";
        echo "Город: {$a['city']}<br>";
        echo "Email: {$a['email']}<br>";
        echo "Любимый язык: {$a['language']}<br>";
        echo "Опыт: {$a['experience']} лет<br>";
        echo "<hr></div>";
    }
}
?>

