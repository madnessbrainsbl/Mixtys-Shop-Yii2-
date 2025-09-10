<?php
// ====== Конфиг БД берём из web.php (Yii config) ======
$web = require __DIR__ . '/../app/config/web.php';
$dbConf = $web['components']['db'];
$dsn  = $dbConf['dsn'];
$user = $dbConf['username'];
$pass = $dbConf['password'];

$pdo = new PDO($dsn, $user, $pass, [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
]);

$uploadDir = __DIR__ . '/uploads/products/';
$uploadUrl = '/uploads/products/';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $productId = (int)($_POST['product_id'] ?? 0);
  if ($productId <= 0) {
    $msg = 'Укажите корректный ID товара.';
  } elseif (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    $msg = 'Загрузите файл изображения.';
  } else {
    $f = $_FILES['image'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $f['tmp_name']);
    finfo_close($finfo);

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($allowed[$mime])) {
      $msg = 'Разрешены только JPG, PNG, WEBP.';
    } else {
      $ext = $allowed[$mime];
      // Название файла: <productId>_<timestamp>.<ext>
      $filename = $productId . '_' . time() . '.' . $ext;
      $target = $uploadDir . $filename;
      if (!move_uploaded_file($f['tmp_name'], $target)) {
        $msg = 'Не удалось сохранить файл на сервер.';
      } else {
        // Обновляем products.image
        $stmt = $pdo->prepare("UPDATE products SET image = :img WHERE id = :id");
        $stmt->execute([':img' => $filename, ':id' => $productId]);
        $msg = 'Готово! Файл загружен и привязан к товару.';
      }
    }
  }
}
?>
<!doctype html>
<html lang="ru">
<meta charset="utf-8">
<title>Загрузка фото товара</title>
<body style="font-family: system-ui, sans-serif; max-width:640px; margin:40px auto;">
  <h1>Загрузка фото товара</h1>
  <?php if ($msg): ?>
    <p style="padding:10px;background:#f5f5f5;border:1px solid #ddd;"><?=htmlspecialchars($msg)?></p>
  <?php endif; ?>
  <form method="post" enctype="multipart/form-data">
    <p>
      <label>ID товара: <input type="number" name="product_id" required style="width:120px"></label>
    </p>
    <p>
      <input type="file" name="image" accept="image/jpeg,image/png,image/webp" required>
    </p>
    <p><button type="submit">Загрузить</button></p>
  </form>
  <p>Файлы кладутся в: <code>/web/uploads/products/</code>, в БД в <code>products.image</code> пишется имя файла.</p>
</body>
</html>
