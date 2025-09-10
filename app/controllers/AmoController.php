<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\helpers\Json;

/**
 * Контроллер для работы с AmoCRM
 * Доступ по адресу: /amocrm/auth
 */
class AmoController extends Controller
{
    // Отключаем проверку CSRF для этого действия
    public $enableCsrfValidation = false;

    // === НАСТРОЙКИ — ЗАМЕНИ НА СВОИ ===
    private $subdomain = 'mixtys'; // твой субдомен в AmoCRM (без .amocrm.ru)
    private $clientId = 'ВСТАВЬ_СВОЙ_CLIENT_ID'; // из настроек интеграции
    private $clientSecret = 'ВСТАВЬ_СВОЙ_CLIENT_SECRET'; // из настроек интеграции
    private $redirectUri = 'https://mixtys.ru/amocrm/auth'; // должен совпадать с указанным в AmoCRM
    // ===================================

    /**
     * Действие /amocrm/auth
     * Шаг 1: Перенаправляет на AmoCRM для авторизации
     * Шаг 2: Получает код и запрашивает токены
     * Шаг 3: Сохраняет токены в файл
     */
    public function actionAuth()
    {
        // Получаем параметр 'code' из URL (например: ?code=abc123xyz)
        $code = Yii::$app->request->get('code');

        // Если кода нет — значит, это первый шаг: переходим на авторизацию
        if (!$code) {
            $url = "https://{$this->subdomain}.amocrm.ru/oauth?client_id={$this->clientId}&state=auth&redirect_uri=" . urlencode($this->redirectUri) . "&mode=post_message";
            return $this->redirect($url);
        }

        // Если код есть — запрашиваем токены
        $tokenUrl = "https://{$this->subdomain}.amocrm.ru/oauth2/access_token";
        $data = [
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'grant_type' => 'authorization_code',
            'code' => $code,
            'redirect_uri' => $this->redirectUri,
        ];

        // Отправляем POST-запрос
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_URL, $tokenUrl);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));
        $response = curl_exec($curl);
        curl_close($curl);

        // Преобразуем ответ из JSON
        $result = Json::decode($response);

        // Если токены получены — сохраняем
        if (isset($result['access_token'])) {
            $result['created_at'] = time(); // время получения токена
            $tokenFile = Yii::$app->runtimePath . '/amocrm_tokens.json';
            file_put_contents($tokenFile, Json::encode($result));
            echo "<h1>✅ Успешно!</h1>
                  <p>Токены получены и сохранены в <code>runtime/amocrm_tokens.json</code></p>
                  <p>Теперь ты можешь отправлять заказы в AmoCRM.</p>";
        } else {
            echo "<h1>❌ Ошибка получения токенов</h1>
                  <p><strong>Ответ AmoCRM:</strong><br><pre>" . print_r($result, true) . "</pre></p>";
        }
    }
}