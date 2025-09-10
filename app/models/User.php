<?php
namespace app\models;

use Yii;
use yii\bolt\models\Setting;
use carono\exchange1c\interfaces\PartnerInterface;

class User extends \yii\bolt\components\ActiveRecord implements \yii\web\IdentityInterface
{
    static $rootUser = [
        'admin_id' => 0,
        'username' => 'root',
        'password' => '',
        'auth_key' => '',
        'access_token' => ''
    ];

    public static function tableName()
    {
        return 'users';
    }

    public function rules()
    {
        return [
            ['username', 'trim'],
            //['username', 'unique'],
            ['phone', 'trim'],
            ['image', 'trim'],
            ['name', 'trim'],
            ['name', 'required', 'on' => 'edit'],
            ['surname', 'trim'],
            ['password', 'required', 'on' => 'create'],
            ['password', 'safe'],
            ['access_token', 'default', 'value' => null]
        ];
    }

    public function attributeLabels()
    {
        return [
            'username' => Yii::t('bolt', 'Username'),
            'password' => Yii::t('bolt', 'Password'),
            'phone' => Yii::t('bolt', 'Phone'),
        ];
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($this->isNewRecord) {
                $this->auth_key = $this->generateAuthKey();
                $this->password = $this->hashPassword($this->password);
            } else {
                $this->password = $this->password != '' ? $this->hashPassword($this->password) : $this->oldAttributes['password'];
            }
            return true;
        } else {
            return false;
        }
    }

    public static function findIdentity($id)
    {
        $result = null;
        try {
            $result = $id == self::$rootUser['admin_id']
                ? static::createRootUser()
                : static::findOne($id);
        } catch (\yii\base\InvalidConfigException $e) {
        }
        return $result;
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['access_token' => $token]);
    }

    public static function findByUsername($username)
    {
        if ($username === self::$rootUser['username']) {
            return static::createRootUser();
        }
        return static::findOne(['username' => $username]);
    }
    
    public static function findByAuthKey($authkey)
    {
        return static::findOne(['auth_key' => $authkey]);
    }

    public function getId()
    {
        return $this->admin_id;
    }

    public function getAuthKey()
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    public function validatePassword($password)
    {
        return $this->password === $this->hashPassword($password);
    }

    private function hashPassword($password)
    {
        return sha1($password . $this->getAuthKey() . Setting::get('password_salt'));
    }

    private function generateAuthKey()
    {
        return Yii::$app->security->generateRandomString();
    }

    public static function createRootUser()
    {
        return new static(array_merge(self::$rootUser, [
            'password' => Setting::get('root_password'),
            'auth_key' => Setting::get('root_auth_key')
        ]));
    }

    public function isRoot()
    {
        return $this->username === self::$rootUser['username'];
    }
    
    public function getExportFields1c($context = null)
    {
        return [
            'Наименование' => $this->surname.' '.$this->name,
            'ПолноеНаименование' => $this->surname.' '.$this->name,
            'Фамилия' => $this->surname,
            'Имя' => $this->name,
			'Контакты' => [
                [
                    '@name' => 'Контакт',
                    'Тип' => 'Почта',
                    'Значение' => $this->username,
                ],
                [
                    '@name' => 'Контакт',
                    'Тип' => 'ТелефонРабочий',
                    'Значение' => $this->phone,
                ],
            ],
        ];
    }
    
    public function getProducts()
	{
		return $this->hasMany(Products::className(), ['id' => 'product_id'])->viaTable('wishlist', ['user_id' => 'id']);
	}
	
	public function getCartProducts()
	{
		return $this->hasMany(Products::className(), ['id' => 'product_id'])->viaTable('cart', ['user_id' => 'id']);
	}
	
// 	public static function newPassword()
// 	{
// 	    return sha1('asd123' . 'hYALthZFXcGfezy2RJPzd0XmYfCPXAGq' . Setting::get('password_salt'));
// 	}
}
