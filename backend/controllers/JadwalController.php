<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\Dosen;
use common\models\Jadwal;
use common\models\MataKuliah;
use common\models\TahunAjaran;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * CRUD Jadwal Perkuliahan.
 */
class JadwalController extends BaseController
{
    public function actionIndex(): string
    {
        $query = Jadwal::find()->with(['mataKuliah', 'dosen', 'tahunAjaran']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => ['hari' => SORT_ASC, 'jam_mulai' => SORT_ASC],
                'attributes' => [
                    'hari' => [
                        'asc' => [Jadwal::orderByHariExpression()],
                        'desc' => [Jadwal::orderByHariExpression('hari', true)],
                        'label' => 'Hari',
                    ],
                    'jam_mulai',
                    'jam_selesai',
                    'mata_kuliah_id',
                    'dosen_id',
                    'kelas',
                    'ruang',
                ],
            ],
            'pagination' => ['pageSize' => 20],
        ]);

        return $this->render('index', ['dataProvider' => $dataProvider]);
    }

    public function actionView(int $id): string
    {
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    public function actionCreate(): string|Response
    {
        $model = new Jadwal();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Jadwal berhasil ditambahkan.');

            return $this->redirect(['index']);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Jadwal berhasil diperbarui.');

            return $this->redirect(['index']);
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete(int $id): Response
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Jadwal berhasil dihapus.');

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): Jadwal
    {
        if (($model = Jadwal::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Data tidak ditemukan.');
    }
}
