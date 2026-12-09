<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\Krs;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Verifikasi & persetujuan KRS.
 */
class KrsController extends BaseController
{
    public function actionIndex(): string
    {
        $query = Krs::find()->with(['mahasiswa.prodi', 'tahunAjaran'])->orderBy(['id' => SORT_DESC]);

        if (($status = (string) Yii::$app->request->get('status', '')) !== '') {
            $query->andWhere(['status' => $status]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 20],
        ]);

        return $this->render('index', ['dataProvider' => $dataProvider, 'status' => $status]);
    }

    public function actionView(int $id): string
    {
        $model = $this->findModel($id);

        return $this->render('view', ['model' => $model]);
    }

    public function actionApprove(int $id): Response
    {
        $model = $this->findModel($id);
        $model->status = Krs::STATUS_APPROVED;
        $model->save(false);
        Yii::$app->session->setFlash('success', 'KRS ' . $model->nomor . ' telah disetujui.');

        return $this->redirect(['view', 'id' => $id]);
    }

    public function actionReject(int $id): Response
    {
        $model = $this->findModel($id);
        $model->status = Krs::STATUS_REJECTED;
        $model->save(false);
        Yii::$app->session->setFlash('error', 'KRS ' . $model->nomor . ' ditolak.');

        return $this->redirect(['view', 'id' => $id]);
    }

    protected function findModel(int $id): Krs
    {
        if (($model = Krs::find()->with(['mahasiswa.prodi', 'tahunAjaran', 'krsDetails.jadwal.mataKuliah', 'krsDetails.jadwal.dosen'])->where(['id' => $id])->one()) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Data tidak ditemukan.');
    }
}
