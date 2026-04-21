<?php
use yii\helpers\Html;
?>

<h1>Productos</h1>

<p>
    <?= Html::a('Crear Producto', ['create'], ['class' => 'btn btn-success']) ?>
</p>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Precio</th>
        <th>Stock</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($productos as $p): ?>
    <tr>
        <td><?= $p->id ?></td>
        <td><?= $p->nombre ?></td>
        <td><?= $p->precio ?></td>
        <td><?= $p->stock ?></td>
        <td>
            <?= Html::a('Ver', ['view', 'id' => $p->id]) ?> |
            <?= Html::a('Editar', ['update', 'id' => $p->id]) ?> |
            <?= Html::a('Eliminar', ['delete', 'id' => $p->id], [
                'data' => ['confirm' => '¿Seguro?', 'method' => 'post']
            ]) ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>