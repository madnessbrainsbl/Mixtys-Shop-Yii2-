<?php
// Если форма отправлена
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = $_POST['code'] ?? null;

    if ($code && isset($_FILES['image'])) {
        $file = $_FILES['image'];

        // Проверка на ошибки
        if ($file['error'] === UPLOAD_ERR_OK) {
            $imgData = file_get_contents($file['tmp_name']);

            // Подключаемся к базе
            $pdo = new PDO(
                "mysql:host=localhost;dbname=u3159973_default;charset=utf8",
                "u3159973_default",
                "XFO7sk34yQO6nPl3"
            );

            // Если таблицы ещё нет — создаём
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS product_images (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    product_code VARCHAR(255) NOT NULL,
                    image LONGBLOB NOT NULL
                )
            ");

            // Удаляем старое фото для этого кода (если было)
            $stmt = $pdo->prepare("DELETE FROM product_images WHERE product_code = ?");
            $stmt->execute([$code]);

            // Сохраняем новое
            $stmt = $pdo->prepare("INSERT INTO product_images (product_code, image) VALUES (?, ?)");
            $stmt->bindParam(1, $code);
            $stmt->bindParam(2, $imgData, PDO::PARAM_LOB);
            $stmt->execute();

            echo "<p style='color:green;'>Фото успешно загружено для товара $code!</p>";
        } else {
            echo "<p style='color:red;'>Ошибка загрузки файла</p>";
        }
    } else {
        echo "<p style='color:red;'>Не указан код или файл</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Загрузка изображения</title>
</head>
<body>
    <h2>Загрузить фото товара</h2>
    <form action="upload-image.php" method="post" enctype="multipart/form-data">
        <label>Код товара:</label><br>
        <input type="text" name="code" required><br><br>

        <label>Фото:</label><br>
        <input type="file" name="image" accept="image/*" required><br><br>

        <button type="submit">Загрузить</button>
    </form>
</body>
</html>
