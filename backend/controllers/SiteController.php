<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\LoginForm;
use common\models\Dosen;
use common\models\Jadwal;
use common\models\Krs;
use common\models\Mahasiswa;
use common\models\MataKuliah;
use common\models\Nilai;
use common\models\PengajuanAkun;
use common\models\Presensi;
use common\models\Prodi;
use common\models\TahunAjaran;
use Yii;
use yii\filters\VerbFilter;
use yii\web\ErrorAction;
use yii\web\Response;

/**
 * Site controller (backend).
 */
class SiteController extends BaseController
{
    public function behaviors(): array
    {
        $behaviors = parent::behaviors();
        $behaviors['access']['rules'][] = [
            'actions' => ['login', 'error'],
            'allow' => true,
        ];
        $behaviors['verbs'] = [
            'class' => VerbFilter::class,
            'actions' => [
                'logout' => ['post'],
            ],
        ];

        return $behaviors;
    }

    public function actions(): array
    {
        return [
            'error' => [
                'class' => ErrorAction::class,
            ],
        ];
    }

    public function actionIndex(): string
    {
        $tahunAktif = TahunAjaran::getAktif();
        $counts = [
            'mahasiswa' => (int) Mahasiswa::find()->count(),
            'dosen' => (int) Dosen::find()->count(),
            'mataKuliah' => (int) MataKuliah::find()->count(),
            'prodi' => (int) Prodi::find()->count(),
            'jadwal' => (int) Jadwal::find()->count(),
            'krsMenunggu' => (int) Krs::find()->where(['status' => Krs::STATUS_SUBMITTED])->count(),
            'krsDisetujui' => (int) Krs::find()->where(['status' => Krs::STATUS_APPROVED])->count(),
        ];

        if (Yii::$app->user->identity->hasRole('admin')) {
            $counts['pengajuanMenunggu'] = PengajuanAkun::findPendingCount();
        }

        return $this->render('index', [
            'counts' => $counts,
            'tahunAktif' => $tahunAktif,
            'jadwalTerbaru' => Jadwal::find()->with(['mataKuliah', 'dosen'])->orderBy(['id' => SORT_DESC])->limit(5)->all(),
            'krsTerbaru' => Krs::find()->with(['mahasiswa'])->orderBy(['id' => SORT_DESC])->limit(5)->all(),
        ]);
    }

    public function actionLogin(): string|Response
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $this->layout = 'login';

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            $role = Yii::$app->user->identity->getPrimaryRole();
            if (in_array($role, ['admin', 'kaprodi'], true)) {
                return $this->goBack();
            }

            Yii::$app->user->logout();
            Yii::$app->session->setFlash('error', 'Akun ini bukan akun Admin/Kaprodi. Silakan login melalui portal mahasiswa/dosen.');
            $model->password = '';

            return $this->render('login', ['model' => $model]);
        }

        $model->password = '';

        return $this->render('login', [
            'model' => $model,
        ]);
    }

    public function actionLogout(): Response
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }
}
