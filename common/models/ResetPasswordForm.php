<?php

declare(strict_types=1);

namespace common\models;

use Yii;
use yii\base\InvalidArgumentException;
use yii\base\Model;

/**
 * Formulir penetapan password baru dari tautan reset.
 */
class ResetPasswordForm extends Model
{
    public string $password = '';
    public string $password_confirm = '';

    /**
     * Role yang diizinkan memakai portal ini. Kosong berarti semua role aktif.
     *
     * @var string[]
     */
    public array $allowedRoles = [];

    private User|null $_user = null;

    /**
     * @param string $token token reset password
     * @param array $config konfigurasi tambahan model
     * @throws InvalidArgumentException jika token kosong, tidak valid, kedaluwarsa, atau bukan milik portal
     */
    public function __construct(string $token, array $config = [])
    {
        parent::__construct($config);

        if ($token === '') {
            throw new InvalidArgumentException('Tautan reset password tidak valid.');
        }

        $user = User::findByPasswordResetToken($token);
        if (!$user) {
            throw new InvalidArgumentException('Tautan reset password tidak valid atau sudah kedaluwarsa.');
        }

        if ($this->allowedRoles !== []) {
            $roles = $user->getRoleNames();
            if (array_intersect($this->allowedRoles, $roles) === []) {
                throw new InvalidArgumentException('Tautan reset password tidak berlaku untuk portal ini.');
            }
        }

        $this->_user = $user;
    }

    public function rules(): array
    {
        return [
            [['password', 'password_confirm'], 'required', 'message' => 'Kolom ini wajib diisi.'],
            ['password', 'string', 'min' => (int) (Yii::$app->params['user.passwordMinLength'] ?? 8), 'tooShort' => 'Password minimal {min} karakter.'],
            ['password_confirm', 'compare', 'compareAttribute' => 'password', 'message' => 'Konfirmasi password tidak sama.'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'password' => 'Password baru',
            'password_confirm' => 'Ulangi password baru',
        ];
    }

    /**
     * Menyimpan password baru, menghapus token reset, dan memperbarui auth key.
     */
    public function resetPassword(): bool
    {
        $user = $this->_user;
        if ($user === null) {
            return false;
        }

        $user->setPassword($this->password);
        $user->removePasswordResetToken();
        $user->generateAuthKey();

        return $user->save(false);
    }

    public function getUsername(): string
    {
        return $this->_user?->username ?? '';
    }

    public function getEmail(): string
    {
        return $this->_user?->email ?? '';
    }

    public function getDisplayName(): string
    {
        return $this->_user?->getDisplayName() ?? '';
    }
}
