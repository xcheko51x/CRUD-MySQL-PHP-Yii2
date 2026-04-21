<?php

namespace app\controllers;

use Yii;
use app\models\Producto;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class ProductoController extends Controller
{
    // LISTAR
    public function actionIndex()
    {
        $productos = Producto::find()->all();

        return $this->render('index', [
            'productos' => $productos
        ]);
    }

    // VER UNO
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id)
        ]);
    }

    // CREAR
    public function actionCreate()
    {
        $model = new Producto();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('create', [
            'model' => $model
        ]);
    }

    // ACTUALIZAR
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model
        ]);
    }

    // ELIMINAR
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        return $this->redirect(['index']);
    }

    // BUSCAR MODELO
    protected function findModel($id)
    {
        if (($model = Producto::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Producto no encontrado.');
    }
}