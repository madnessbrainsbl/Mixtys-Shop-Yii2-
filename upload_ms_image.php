<?php
$productId = "baf4a779-5764-11ec-0a80-060a000e5aae";
$token     = "f07c333a291614c7a721d64b8637abdc3a289590";
$filePath  = __DIR__ . "/image.jpg";

if (!file_exists($filePath)) {
    die("Файл не найден: $filePath\n");
}

$url = "https://api.moysklad.ru/api/remap/1.2/entity/product/$productId/images";

// ⚡️ Только так!
$cfile = new CURLFile($filePath, "image/jpeg", basename($filePath));

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL            => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => ["file" => $cfile],
    CURLOPT_HTTPHEADER     => [
        "Authorization: Bearer $token",
        "Accept: application/json"
    ],
]);

$response = curl_exec($ch);
$err  = curl_error($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP code: $code\n";
if ($err) echo "cURL error: $err\n";
echo "Response:\n$response\n";
