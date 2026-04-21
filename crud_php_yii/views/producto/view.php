<?php
use yii\helpers\Html;
?>

<h1><?= $model->nombre ?></h1>

<p><b>Precio:</b> <?= $model->precio ?></p>
<p><b>Stock:</b> <?= $model->stock ?></p>

<p>
    <?= Html::a('Editar', ['update', 'id' => $model->id]) ?>
</p>