<form action="handler.php" method="post" enctype="multipart/form-data">
    <label>Имя: <input type="text" name="name" required></label><br><br>
    
    <label>Фото: <input type="file" name="photo" accept="image/*" required></label><br><br>
    
    <label>Возраст: <input type="number" name="age" required></label><br><br>
    
    <label>Город: <input type="text" name="city" required></label><br><br>
    
    <label>Email: <input type="email" name="email" required></label><br><br>
    
    <label>Любимый язык программирования: <input type="text" name="language" required></label><br><br>
    
    <label>Опыт в программировании (лет): <input type="number" name="experience" required></label><br><br>
    
    <button type="submit" name="submit">Добавить</button>
</form>
