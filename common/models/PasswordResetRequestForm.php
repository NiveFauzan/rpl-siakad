<?php

declare(strict_types=1);

namespace common\models;

use Yii;
use yii\base\Model;
use yii\helpers\Url;
use yii\mail\BaseMailer;
use yii\mail\MailerInterface;
use Throwable;

/**
 * Formulir permintaan tautan reset password.
 *
 * Dipakai oleh portal frontend (mahasiswa/dosen) dan backend (admin/kaprodi).
 * Pencocokan akun dapat memakai email atau username, tetapi tautan selalu
 * dikirim ke email yang tersimpan di akun.
 */
class PasswordResetRequestForm extends Model
{
    public string $email = '';

    /**
     * Role yang diizinkan memakai portal ini. Kosong berarti semua role aktif.
     *
     * @var string[]
     */
    public array $allowedRoles = [];

    /**
     * Tautan reset yang dapat ditampilkan di lingkungan pengembangan ketika
     * mailer memakai file transport (email tidak dikirim sungguhan).
     */
    public ?string $devResetUrl = null;

    public function rules(): array
    {
        return [
            ['email', 'trim'],
            ['email', 'required', 'message' => 'Email atau username wajib diisi.'],
            ['email', 'string', 'max' => 255, 'message' => 'Email atau username terlalu panjang.'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'email' => 'Email atau username',
        ];
    }

    /**
     * Membuat token reset dan mengirim email tautan reset password.
     *
     * @param MailerInterface $mailer komponen mailer aplikasi
     * @param string $supportEmail alamat pengirim email
     * @param string $appName nama aplikasi untuk nama pengirim
     * @return bool true jika akun ditemukan dan email berhasil dikirim
     */
    public function sendEmail(MailerInterface $mailer, string $supportEmail, string $appName): bool
    {
        $this->devResetUrl = null;

        $user = User::find()
            ->where(['status' => User::STATUS_ACTIVE])
            ->andWhere(['or', ['email' => $this->email], ['username' => $this->email]])
            ->one();

        if (!$user) {
            return false;
        }

        if ($this->allowedRoles !== []) {
            $roles = $user->getRoleNames();
            if (array_intersect($this->allowedRoles, $roles) === []) {
                return false;
            }
        }

        $user->generatePasswordResetToken();
        if (!$user->save(false)) {
            return false;
        }

        $resetUrl = Url::to(['site/reset-password', 'token' => $user->password_reset_token], true);
        $portalLabel = $this->resolvePortalLabel($user);

        $useFileTransport = $mailer instanceof BaseMailer && $mailer->useFileTransport;
        if ($useFileTransport) {
            $this->devResetUrl = $resetUrl;
        }

        try {
            return $mailer
                ->compose(
                    ['html' => 'passwordResetToken-html', 'text' => 'passwordResetToken-text'],
                    [
                        'user' => $user,
                        'resetUrl' => $resetUrl,
                        'portalLabel' => $portalLabel,
                    ],
                )
                ->setFrom([$supportEmail => $appName])
                ->setTo([$user->email => $user->getDisplayName()])
                ->setSubject('Reset password akun SIAKAD')
                ->send();
        } catch (Throwable $e) {
            Yii::error('Gagal mengirim email reset password: ' . $e->getMessage(), __METHOD__);

            return false;
        }
    }

    private function resolvePortalLabel(User $user): string
    {
        $roles = $user->getRoleNames();
        if (array_intersect(['admin', 'kaprodi'], $roles) !== []) {
            return 'Portal Administrasi';
        }

        return 'Portal Akademik';
    }
}
