<?php

declare(strict_types=1);

namespace frontend\models;

use common\models\Dosen;
use common\models\Mahasiswa;
use common\models\PengajuanAkun;
use common\models\User;
use Yii;
use yii\base\Model;

/**
 * Formulir pengajuan akun (klaim akun) untuk mahasiswa/dosen.
 *
 * Pemohon tidak boleh memilih role. Role ditentukan dari jenis identitas
 * yang berhasil diverifikasi, dan akun baru dibuat setelah Admin menyetujui.
 */
class PengajuanAkunForm extends Model
{
    public string $tipe = PengajuanAkun::TIPE_MAHASISWA;
    public string $identitas = '';
    public string $username = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirm = '';

    public function rules(): array
    {
        return [
            [['tipe', 'identitas', 'username', 'email', 'password', 'password_confirm'], 'required'],
            [['tipe'], 'in', 'range' => array_keys(PengajuanAkun::tipeLabels())],
            [['username'], 'trim'],
            [['username'], 'string', 'min' => 4, 'max' => 32],
            [['username'], 'match', 'pattern' => '/^[A-Za-z0-9._-]+$/', 'message' => 'Username hanya boleh berisi huruf, angka, titik, garis bawah, dan strip.'],
            [['username'], 'validateUsername'],
            [['email'], 'trim'],
            [['email'], 'email'],
            [['identitas'], 'string', 'max' => 20],
            [['identitas'], 'match', 'pattern' => '/^[0-9]+$/', 'message' => 'NIM/NIDN hanya boleh berisi angka.'],
            [['password'], 'string', 'min' => 8, 'message' => 'Password minimal 8 karakter.'],
            [['password_confirm'], 'compare', 'compareAttribute' => 'password', 'message' => 'Konfirmasi password tidak sama.'],
            [['identitas'], 'validateIdentitas'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'tipe' => 'Jenis Pemohon',
            'identitas' => 'NIM / NIDN',
            'username' => 'Username',
            'email' => 'Email',
            'password' => 'Password',
            'password_confirm' => 'Ulangi Password',
        ];
    }

    public function beforeValidate(): bool
    {
        $this->identitas = trim($this->identitas);
        $this->email = trim($this->email);
        $this->username = trim($this->username);

        return parent::beforeValidate();
    }

    /**
     * Memastikan identitas benar-benar milik mahasiswa/dosen yang belum berakun.
     */
    public function validateIdentitas(string $attribute): void
    {
        if ($this->hasErrors($attribute)) {
            return;
        }

        $master = $this->resolveMaster();

        if ($master === null) {
            $label = $this->tipe === PengajuanAkun::TIPE_DOSEN ? 'NIDN' : 'NIM';
            $this->addError($attribute, $label . ' tidak terdaftar pada data akademik.');

            return;
        }

        if (!empty($master->user_id)) {
            $this->addError($attribute, 'Identitas ini sudah memiliki akun. Silakan masuk atau hubungi Admin Akademik.');

            return;
        }

        $pending = PengajuanAkun::find()
            ->where([
                'tipe' => $this->tipe,
                'identitas' => $this->identitas,
                'status' => PengajuanAkun::STATUS_PENDING,
            ])
            ->exists();

        if ($pending) {
            $this->addError($attribute, 'Pengajuan untuk identitas ini masih menunggu verifikasi Admin Akademik.');

            return;
        }
    }

    public function validateUsername(string $attribute): void
    {
        if ($this->hasErrors($attribute)) {
            return;
        }

        $taken = User::find()->where(['username' => $this->username])->exists()
            || PengajuanAkun::find()
                ->where(['username' => $this->username, 'status' => PengajuanAkun::STATUS_PENDING])
                ->exists();

        if ($taken) {
            $this->addError($attribute, 'Username sudah dipakai. Silakan pilih username lain.');
        }
    }

    /**
     * Menyimpan pengajuan baru dengan status menunggu verifikasi.
     */
    public function submit(): bool
    {
        if (!$this->validate()) {
            return false;
        }

        $master = $this->resolveMaster();

        if ($master === null) {
            $this->addError('identitas', 'Data akademik untuk identitas ini tidak ditemukan.');

            return false;
        }

        $pengajuan = new PengajuanAkun();
        $pengajuan->tipe = $this->tipe;
        $pengajuan->identitas = $this->identitas;
        $pengajuan->nama = $master->nama;
        $pengajuan->email = $this->email;
        $pengajuan->username = $this->username;
        $pengajuan->status = PengajuanAkun::STATUS_PENDING;
        $pengajuan->password_hash = Yii::$app->security->generatePasswordHash($this->password);

        if (!$pengajuan->save()) {
            foreach ($pengajuan->getFirstErrors() as $error) {
                $this->addError('identitas', $error);
            }

            return false;
        }

        return true;
    }

    public function resolveMaster(): Mahasiswa|Dosen|null
    {
        return match ($this->tipe) {
            PengajuanAkun::TIPE_MAHASISWA => Mahasiswa::findOne(['nim' => $this->identitas]),
            PengajuanAkun::TIPE_DOSEN => Dosen::findOne(['nidn' => $this->identitas]),
            default => null,
        };
    }
}
