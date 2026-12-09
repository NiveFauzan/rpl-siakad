<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\Mahasiswa;
use common\models\Prodi;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * CRUD Mahasiswa.
 */
class MahasiswaController extends BaseController
{
    public function actionIndex(): string
    {
        $query = Mahasiswa::find()->with(['prodi']);

        if (($cari = (string) Yii::$app->request->get('cari', '')) !== '') {
            $query->andWhere(['or',
                ['like', 'nim', $cari],
                ['like', 'nama', $cari],
            ]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => ['nim' => SORT_ASC],
            ],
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
        $model = new Mahasiswa();
        $model->angkatan = (int) date('Y');

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Data mahasiswa berhasil ditambahkan.');

            return $this->redirect(['index']);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Data mahasiswa berhasil diperbarui.');

            return $this->redirect(['index']);
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete(int $id): Response
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Data mahasiswa berhasil dihapus.');

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): Mahasiswa
    {
        if (($model = Mahasiswa::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Data tidak ditemukan.');
    }
}
