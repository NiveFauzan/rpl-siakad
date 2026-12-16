<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\PengajuanAkun;
use common\models\User;
use Throwable;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Verifikasi pengajuan akun mahasiswa/dosen (khusus Admin Akademik).
 *
 * Role akun baru selalu diturunkan dari jenis pengajuan (mahasiswa/dosen),
 * tidak pernah dari input pengguna.
 */
class PengajuanAkunController extends BaseController
{
    public array $allowedRoles = ['admin'];

    public function behaviors(): array
    {
        $behaviors = parent::behaviors();
        $behaviors['verbs'] = [
            'class' => VerbFilter::class,
            'actions' => [
                'approve' => ['post'],
                'reject' => ['post'],
            ],
        ];

        return $behaviors;
    }

    public function actionIndex(): string
    {
        $status = (string) Yii::$app->request->get('status', PengajuanAkun::STATUS_PENDING);

        $query = PengajuanAkun::find()
            ->with('reviewer')
            ->orderBy(['created_at' => SORT_DESC]);

        if ($status !== '') {
            $query->andWhere(['status' => $status]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 20],
        ]);

        $counts = [
            PengajuanAkun::STATUS_PENDING => PengajuanAkun::find()->where(['status' => PengajuanAkun::STATUS_PENDING])->count(),
            PengajuanAkun::STATUS_APPROVED => PengajuanAkun::find()->where(['status' => PengajuanAkun::STATUS_APPROVED])->count(),
            PengajuanAkun::STATUS_REJECTED => PengajuanAkun::find()->where(['status' => PengajuanAkun::STATUS_REJECTED])->count(),
        ];

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'status' => $status,
            'counts' => $counts,
        ]);
    }

    public function actionView(int $id): string
    {
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    public function actionApprove(int $id): Response
    {
        $model = $this->findModel($id);

        if (!$model->isPending()) {
            Yii::$app->session->setFlash('error', 'Pengajuan ini sudah diproses sebelumnya.');

            return $this->redirect(['view', 'id' => $id]);
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            $master = $model->resolveMaster();

            if ($master === null) {
                throw new \RuntimeException('Data akademik untuk identitas ini tidak ditemukan.');
            }

            if (!empty($master->user_id)) {
                throw new \RuntimeException('Identitas ini sudah memiliki akun terhubung.');
            }

            if (User::find()->where(['username' => $model->username])->exists()) {
                throw new \RuntimeException('Username "' . $model->username . '" sudah dipakai akun lain.');
            }

            $user = new User();
            $user->username = $model->username;
            $user->nama = $model->nama;
            $user->email = $model->email;
            $user->password_hash = $model->password_hash;
            $user->generateAuthKey();
            $user->status = User::STATUS_ACTIVE;

            if (!$user->save()) {
                throw new \RuntimeException(implode(' ', $user->getFirstErrors()));
            }

            $role = Yii::$app->authManager->getRole($model->tipe);

            if ($role === null) {
                throw new \RuntimeException('Role untuk jenis pengajuan tidak ditemukan.');
            }

            Yii::$app->authManager->assign($role, $user->id);

            $master->user_id = $user->id;

            if (!$master->save(false)) {
                throw new \RuntimeException('Gagal menautkan akun ke data akademik.');
            }

            $model->status = PengajuanAkun::STATUS_APPROVED;
            $model->reviewed_by = (int) Yii::$app->user->id;
            $model->reviewed_at = time();

            if (!$model->save(false)) {
                throw new \RuntimeException('Gagal memperbarui status pengajuan.');
            }

            $transaction->commit();

            Yii::$app->session->setFlash(
                'success',
                'Pengajuan disetujui. Akun "' . $model->username . '" aktif dengan role ' . $model->getTipeLabel() . '.',
            );
        } catch (Throwable $e) {
            $transaction->rollBack();
            Yii::$app->session->setFlash('error', 'Pengajuan gagal disetujui: ' . $e->getMessage());
        }

        return $this->redirect(['view', 'id' => $id]);
    }

    public function actionReject(int $id): Response
    {
        $model = $this->findModel($id);

        if (!$model->isPending()) {
            Yii::$app->session->setFlash('error', 'Pengajuan ini sudah diproses sebelumnya.');

            return $this->redirect(['view', 'id' => $id]);
        }

        $catatan = trim((string) Yii::$app->request->post('catatan', ''));

        if (mb_strlen($catatan) < 10) {
            Yii::$app->session->setFlash('error', 'Alasan penolakan wajib diisi minimal 10 karakter.');

            return $this->redirect(['view', 'id' => $id]);
        }

        $model->status = PengajuanAkun::STATUS_REJECTED;
        $model->catatan = $catatan;
        $model->reviewed_by = (int) Yii::$app->user->id;
        $model->reviewed_at = time();
        $model->save(false);

        Yii::$app->session->setFlash('success', 'Pengajuan akun ditolak dan alasan sudah disimpan.');

        return $this->redirect(['view', 'id' => $id]);
    }

    protected function findModel(int $id): PengajuanAkun
    {
        if (($model = PengajuanAkun::find()->with('reviewer')->where(['id' => $id])->one()) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Data pengajuan tidak ditemukan.');
    }
}
