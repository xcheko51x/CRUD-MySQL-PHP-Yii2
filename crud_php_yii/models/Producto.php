<?php

namespace app\models;

use yii\db\ActiveRecord;

class Producto extends ActiveRecord
{
    public static function tableName()
    {
        return 'producto';
    }

    public function rules()
    {
        return [
            [['nombre', 'precio', 'stock'], 'required'],
            ['nombre', 'string', 'max' => 100],
            ['precio', 'number'],
            ['stock', 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nombre' => 'Nombre',
            'precio' => 'Precio',
            'stock' => 'Stock',
        ];
    }
}