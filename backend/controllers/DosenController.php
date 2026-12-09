<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\Dosen;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * CRUD Dosen.
 */
class DosenController extends BaseController
{
    public function actionIndex(): string
    {
        $query = Dosen::find()->with(['prodi']);

        if (($cari = (string) Yii::$app->request->get('cari', '')) !== '') {
            $query->andWhere(['or',
                ['like', 'nidn', $cari],
                ['like', 'nama', $cari],
            ]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['nidn' => SORT_ASC]],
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
        $model = new Dosen();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Data dosen berhasil ditambahkan.');

            return $this->redirect(['index']);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Data dosen berhasil diperbarui.');

            return $this->redirect(['index']);
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete(int $id): Response
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Data dosen berhasil dihapus.');

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): Dosen
    {
        if (($model = Dosen::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Data tidak ditemukan.');
    }
}
