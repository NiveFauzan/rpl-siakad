<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\TahunAjaran;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * CRUD Tahun Ajaran.
 */
class TahunAjaranController extends BaseController
{
    public function actionIndex(): string
    {
        $dataProvider = new ActiveDataProvider([
            'query' => TahunAjaran::find()->orderBy(['id' => SORT_DESC]),
            'pagination' => false,
        ]);

        return $this->render('index', ['dataProvider' => $dataProvider]);
    }

    public function actionCreate(): string|Response
    {
        $model = new TahunAjaran();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            if ($model->status === 'aktif') {
                TahunAjaran::updateAll(['status' => 'nonaktif'], ['!=', 'id', $model->id]);
            }
            Yii::$app->session->setFlash('success', 'Tahun ajaran berhasil ditambahkan.');

            return $this->redirect(['index']);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            if ($model->status === 'aktif') {
                TahunAjaran::updateAll(['status' => 'nonaktif'], ['!=', 'id', $model->id]);
            }
            Yii::$app->session->setFlash('success', 'Tahun ajaran berhasil diperbarui.');

            return $this->redirect(['index']);
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete(int $id): Response
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Tahun ajaran berhasil dihapus.');

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): TahunAjaran
    {
        if (($model = TahunAjaran::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Data tidak ditemukan.');
    }
}
