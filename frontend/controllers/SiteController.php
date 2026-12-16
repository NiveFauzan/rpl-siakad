<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\models\ChangePasswordForm;
use common\models\Dosen;
use common\models\Jadwal;
use common\models\Krs;
use common\models\LoginForm;
use common\models\Mahasiswa;
use common\models\Nilai;
use common\models\Presensi;
use common\models\ResetPasswordForm;
use common\models\TahunAjaran;
use common\models\User;
use frontend\models\PasswordResetRequestForm;
use frontend\models\PengajuanAkunForm;
use Yii;
use yii\base\InvalidArgumentException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\Response;

/**
 * Site controller (frontend).
 */
class SiteController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['login', 'ajukan-akun', 'lupa-password', 'reset-password', 'error'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['logout', 'index', 'change-password'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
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
        $user = Yii::$app->user->identity;
        $role = $user->getPrimaryRole();

        if ($role === 'dosen') {
            $dosen = Dosen::findByUserId($user->id);

            return $this->render('index-dosen', [
                'dosen' => $dosen,
                'jadwal' => $dosen ? Jadwal::find()->with(['mataKuliah'])->where(['dosen_id' => $dosen->id])->count() : 0,
            ]);
        }

        $mahasiswa = Mahasiswa::findByUserId($user->id);
        $tahunAktif = TahunAjaran::getAktif();

        $krsAktif = null;
        $totalSks = 0;
        if ($mahasiswa !== null && $tahunAktif !== null) {
            $krsAktif = Krs::find()->where(['mahasiswa_id' => $mahasiswa->id, 'tahun_ajaran_id' => $tahunAktif->id])->orderBy(['id' => SORT_DESC])->one();
            if ($krsAktif !== null) {
                $totalSks = $krsAktif->getTotalSks();
            }
        }

        return $this->render('index', [
            'mahasiswa' => $mahasiswa,
            'tahunAktif' => $tahunAktif,
            'krsAktif' => $krsAktif,
            'totalSks' => $totalSks,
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
            if (in_array($role, ['mahasiswa', 'dosen'], true)) {
                return $this->goBack();
            }

            Yii::$app->user->logout();
            Yii::$app->session->setFlash('error', 'Akun ini adalah akun Admin/Kaprodi. Silakan login melalui panel administrasi.');
            $model->password = '';

            return $this->render('login', ['model' => $model]);
        }

        $model->password = '';

        return $this->render('login', [
            'model' => $model,
        ]);
    }

    public function actionAjukanAkun(): string|Response
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $this->layout = 'login';
        $this->view->params['bodyClass'] = 'login-page-scroll';

        $model = new PengajuanAkunForm();
        if ($model->load(Yii::$app->request->post()) && $model->submit()) {
            Yii::$app->session->setFlash('success', 'Pengajuan akun terkirim. Tunggu verifikasi Admin Akademik sebelum mencoba masuk.');

            return $this->redirect(['login']);
        }

        return $this->render('ajukan-akun', ['model' => $model]);
    }

    public function actionLupaPassword(): string|Response
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $this->layout = 'login';
        $this->view->params['bodyClass'] = 'login-page-scroll';

        $model = new PasswordResetRequestForm();
        $model->allowedRoles = ['mahasiswa', 'dosen'];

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
        $this->view->params['bodyClass'] = 'login-page-scroll';

        try {
            $model = new ResetPasswordForm($token, ['allowedRoles' => ['mahasiswa', 'dosen']]);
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
