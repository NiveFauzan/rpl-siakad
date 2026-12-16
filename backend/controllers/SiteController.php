<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\ChangePasswordForm;
use common\models\LoginForm;
use common\models\Dosen;
use common\models\Jadwal;
use common\models\Krs;
use common\models\Mahasiswa;
use common\models\MataKuliah;
use common\models\Nilai;
use common\models\PasswordResetRequestForm;
use common\models\PengajuanAkun;
use common\models\Presensi;
use common\models\Prodi;
use common\models\ResetPasswordForm;
use common\models\TahunAjaran;
use common\models\User;
use Yii;
use yii\base\InvalidArgumentException;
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
            'actions' => ['login', 'error', 'lupa-password', 'reset-password'],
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

    public function actionLupaPassword(): string|Response
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $this->layout = 'login';

        $model = new PasswordResetRequestForm();
        $model->allowedRoles = ['admin', 'kaprodi'];

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $model->sendEmail(
                Yii::$app->mailer,
                (string) (Yii::$app->params['supportEmail'] ?? 'no-reply@siakad.local'),
                'SIAKAD',
            );

            if ($model->devResetUrl !== null) {
                Yii::$app->session->set('password_reset_dev_url', $model->devResetUrl);
            }

            Yii::$app->session->setFlash(
                'success',
                'Jika email atau username terdaftar sebagai akun aktif, kami telah mengirimkan tautan reset password ke email Anda.',
            );

            return $this->redirect(['lupa-password']);
        }

        $devResetUrl = Yii::$app->session->get('password_reset_dev_url');
        if ($devResetUrl !== null) {
            Yii::$app->session->remove('password_reset_dev_url');
        }

        return $this->render('lupa-password', [
            'model' => $model,
            'devResetUrl' => $devResetUrl,
            'expireMinutes' => intdiv((int) (Yii::$app->params['user.passwordResetTokenExpire'] ?? 3600), 60),
        ]);
    }

    public function actionResetPassword(string $token = ''): string|Response
    {
        $this->layout = 'login';

        try {
            $model = new ResetPasswordForm($token, ['allowedRoles' => ['admin', 'kaprodi']]);
        } catch (InvalidArgumentException $e) {
            Yii::$app->session->setFlash('error', 'Tautan reset password tidak valid atau sudah kedaluwarsa. Silakan minta tautan baru.');

            return $this->redirect(['lupa-password']);
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->resetPassword()) {
                Yii::$app->session->setFlash('success', 'Password berhasil diperbarui. Silakan masuk dengan password baru.');

                return $this->redirect(['login']);
            }

            Yii::$app->session->setFlash('error', 'Terjadi kendala saat menyimpan password baru. Silakan coba lagi.');
        }

        return $this->render('reset-password', ['model' => $model]);
    }

    public function actionChangePassword(): string|Response
    {
        /** @var User $user */
        $user = Yii::$app->user->identity;
        $model = new ChangePasswordForm($user);

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->changePassword()) {
                Yii::$app->session->setFlash('success', 'Password berhasil diperbarui. Gunakan password baru pada login berikutnya.');

                return $this->refresh();
            }

            Yii::$app->session->setFlash('error', 'Terjadi kendala saat menyimpan password baru. Silakan coba lagi.');
        }

        return $this->render('@common/views/account/change-password', ['model' => $model]);
    }

    public function actionLogout(): Response
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }
}
