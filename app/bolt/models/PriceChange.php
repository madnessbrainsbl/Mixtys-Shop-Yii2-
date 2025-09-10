<?php

namespace yii\bolt\models;

use yii\db\ActiveRecord;

class PriceChange extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%price_change}}'; // DB jadval nomi
    }

    public function rules()
    {
        return [
            [['file_name', 'brand', 'status'], 'required'],
            [['file_name', 'brand'], 'string', 'max' => 255],
            [['status'], 'integer'],
        ];
    }
}
