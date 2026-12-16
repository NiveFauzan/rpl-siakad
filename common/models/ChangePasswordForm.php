<?php

declare(strict_types=1);

namespace common\models;

use Yii;
use yii\base\Model;

/**
 * Formulir ganti password untuk pengguna yang sudah masuk.
 */
class ChangePasswordForm extends Model
{
    public string $current_password = '';
    public string $new_password = '';
    public string $new_password_confirm = '';

    private User $_user;

    public function __construct(User $user, array $config = [])
    {
        $this->_user = $user;
        parent::__construct($config);
    }

    public function rules(): array
    {
        return [
            [['current_password', 'new_password', 'new_password_confirm'], 'required', 'message' => 'Kolom ini wajib diisi.'],
            ['current_password', 'validateCurrentPassword'],
            ['new_password', 'string', 'min' => (int) (Yii::$app->params['user.passwordMinLength'] ?? 8), 'tooShort' => 'Password baru minimal {min} karakter.'],
            ['new_password', 'validateNewPassword'],
            ['new_password_confirm', 'compare', 'compareAttribute' => 'new_password', 'message' => 'Konfirmasi password baru tidak sama.'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'current_password' => 'Password saat ini',
            'new_password' => 'Password baru',
            'new_password_confirm' => 'Ulangi password baru',
        ];
    }

    public function validateCurrentPassword(string $attribute, array|null $params): void
    {
        if (!$this->hasErrors() && !$this->_user->validatePassword($this->current_password)) {
            $this->addError($attribute, 'Password saat ini tidak sesuai.');
        }
    }

    public function validateNewPassword(string $attribute, array|null $params): void
    {
        if (!$this->hasErrors($attribute) && $this->_user->validatePassword($this->new_password)) {
            $this->addError($attribute, 'Password baru harus berbeda dari password saat ini.');
        }
    }

    /**
     * Menyimpan password baru dan mengakhiri sesi "ingat saya" di perangkat lain.
     */
    public function changePassword(): bool
    {
        $this->_user->setPassword($this->new_password);
        $this->_user->generateAuthKey();
        $this->_user->removePasswordResetToken();

        return $this->_user->save(false);
    }
}
