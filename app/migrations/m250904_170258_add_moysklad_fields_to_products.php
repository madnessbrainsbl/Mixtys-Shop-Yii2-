<?php

use yii\db\Migration;

class m250904_170258_add_moysklad_fields_to_products extends Migration

{
    public function safeUp()
    {
        $this->addColumn('products', 'external_id', $this->string()->unique()->after('id'));
        $this->addColumn('products', 'sku', $this->string()->after('external_id'));
        $this->addColumn('products', 'quantity', $this->integer()->defaultValue(0)->after('price'));
    }

    public function safeDown()
    {
        $this->dropColumn('products', 'external_id');
        $this->dropColumn('products', 'sku');
        $this->dropColumn('products', 'quantity');
    }
}
