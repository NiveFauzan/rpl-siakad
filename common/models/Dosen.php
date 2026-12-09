<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveRecord;

/**
 * Model Dosen.
 *
 * @property int $id
 * @property int|null $user_id
 * @property string $nidn
 * @property string $nama
 * @property int $prodi_id
 * @property string|null $gelar_depan
 * @property string|null $gelar_belakang
 * @property string $jenis_kelamin
 * @property string|null $alamat
 * @property string|null $telepon
 * @property string|null $email
 */
class Dosen extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%dosen}}';
    }

    public function rules(): array
    {
        return [
            [['nidn', 'nama', 'prodi_id'], 'required'],
            [['prodi_id', 'user_id'], 'integer'],
            [['alamat'], 'string'],
            [['nidn', 'telepon'], 'string', 'max' => 20],
            [['nama', 'email'], 'string', 'max' => 100],
            [['gelar_depan', 'gelar_belakang'], 'string', 'max' => 30],
            [['jenis_kelamin'], 'string', 'max' => 1],
            [['email'], 'email'],
            [['nidn'], 'unique'],
            [['prodi_id'], 'exist', 'skipOnError' => true, 'targetClass' => Prodi::class, 'targetAttribute' => ['prodi_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'user_id' => 'Akun Pengguna',
            'nidn' => 'NIDN',
            'nama' => 'Nama Lengkap',
            'prodi_id' => 'Program Studi',
            'gelar_depan' => 'Gelar Depan',
            'gelar_belakang' => 'Gelar Belakang',
            'jenis_kelamin' => 'Jenis Kelamin',
            'alamat' => 'Alamat',
            'telepon' => 'Telepon',
            'email' => 'Email',
        ];
    }

    public function getProdi(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Prodi::class, ['id' => 'prodi_id']);
    }

    public function getUser(): \yii\db\ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getJadwals(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Jadwal::class, ['dosen_id' => 'id']);
    }

    public function getNamaLengkap(): string
    {
        return trim(($this->gelar_depan ? $this->gelar_depan . ' ' : '') . $this->nama . ($this->gelar_belakang ? ', ' . $this->gelar_belakang : ''));
    }

    public static function findByUserId(int $userId): ?self
    {
        return self::findOne(['user_id' => $userId]);
    }
}
