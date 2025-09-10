<?php
namespace app\models;

use Yii;
use yii\bolt\helpers\Data;
use yii\bolt\behaviors\CacheFlush;

/**
 * Модель для таблицы `orders`.
 *
 * @property int $id
 * @property string|null $name Имя клиента
 * @property string|null $phone Телефон клиента
 * @property string|null $email Email клиента
 * @property string $total_sum Общая стоимость заказа
 * @property string $status Статус заказа
 * @property string|null $created_at Дата создания
 * @property string|null $updated_at Дата обновления
 * @property string|null $payment_id ID платежа в YooKassa
 * @property int|null $user_id ID пользователя (если применимо)
 * @property string|null $slug Уникальный slug (если используется)
 * // Добавьте другие атрибуты вашей таблицы при необходимости
 */
class Orders extends \yii\bolt\components\ActiveRecord
{
	const CACHE_KEY = 'Orders';
	
	public static function tableName()
	{
		return 'orders';
	}
	
	public function behaviors()
	{
		return [
		    CacheFlush::className()
		];
	}

    /**
     * Правила валидации атрибутов.
     * Это необходимо для работы $model->load() и $model->save().
     * @return array
     */
    public function rules()
    {
        return [
        [['name', 'phone', 'total_sum'], 'required'], // Убедитесь, что total_sum используется
        [['email'], 'email'],
        [['total_sum'], 'number'],
        [['status'], 'string'], // Добавьте это, если его нет
        // [['status'], 'in', 'range' => ['new', 'paid', 'shipped', 'cancelled']], // Опционально, ограничение значений
        [['name', 'phone', 'email'], 'string', 'max' => 255],
            // Добавьте правила для других атрибутов при необходимости
        ];
    }

    /**
     * Человекочитаемые названия атрибутов.
     * Используются в ActiveForm и сообщениях об ошибках.
     * @return array
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Имя',
            'phone' => 'Телефон',
            'email' => 'Email',
            'total_sum' => 'Сумма заказа',
            'status' => 'Статус',
            'created_at' => 'Дата создания',
            'updated_at' => 'Дата обновления',
            'payment_id' => 'ID Платежа',
            'user_id' => 'ID Пользователя',
            'slug' => 'Slug',
            // Добавьте метки для других атрибутов при необходимости
        ];
    }
	
	/**
	 * @deprecated Используйте getOrderItems
	 */
	public function getItems()
	{
		return $this->hasMany(OrdersItems::className(), ['order_id' => 'id']);
	}

    /**
     * Связь с элементами заказа.
     * @return \yii\db\ActiveQuery
     */
    public function getOrderItems()
    {
        return $this->hasMany(OrdersItems::class, ['order_id' => 'id']);
    }

    /**
     * Связь с пользователем.
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
	{
		return $this->hasOne(Users::className(), ['admin_id' => 'user_id']); // Проверьте правильность связи
	}
}