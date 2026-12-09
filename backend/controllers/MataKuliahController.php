<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\MataKuliah;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * CRUD Mata Kuliah.
 */
class MataKuliahController extends BaseController
{
    public function actionIndex(): string
    {
        $query = MataKuliah::find()->with(['prodi']);

        if (($cari = (string) Yii::$app->request->get('cari', '')) !== '') {
            $query->andWhere(['or',
                ['like', 'kode', $cari],
                ['like', 'nama', $cari],
            ]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['kode' => SORT_ASC]],
            'pagination' => ['pageSize' => 20],
        ]);

        return $this->render('index', ['dataProvider' => $dataProvider, 'cari' => $cari]);
    }

    public function actionView(int $id): string
    {
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    public function actionCreate(): string|Response
    {
        $model = new MataKuliah();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Mata kuliah berhasil ditambahkan.');

            return $this->redirect(['index']);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Mata kuliah berhasil diperbarui.');

            return $this->redirect(['index']);
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete(int $id): Response
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Mata kuliah berhasil dihapus.');

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): MataKuliah
    {
        if (($model = MataKuliah::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Data tidak ditemukan.');
    }
}
