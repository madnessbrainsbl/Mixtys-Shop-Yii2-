<?php

namespace app\models;

use app\models\Products;
use app\models\User;
use Yii;
use yii\db\ActiveRecord;

class Review extends ActiveRecord
{
    public static function tableName()
    {
        return 'reviews';
    }

    public function rules()
    {
        return [
            [['product_id', 'user_id', 'rating', 'review_text'], 'required'],
            [['product_id', 'user_id', 'rating'], 'integer'],
            [['review_text'], 'string', 'max' => 1000],
            [['rating'], 'integer', 'min' => 1, 'max' => 5],
            [['status'], 'default', 'value' => '0'],
        ];
    }


    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getProduct()
    {
        return $this->hasOne(Products::class, ['id' => 'product_id']);
    }

}

