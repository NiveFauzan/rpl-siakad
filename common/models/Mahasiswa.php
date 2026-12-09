<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveRecord;

/**
 * Model Mahasiswa.
 *
 * @property int $id
 * @property int|null $user_id
 * @property string $nim
 * @property string $nama
 * @property int $prodi_id
 * @property int $angkatan
 * @property int $semester
 * @property string $jenis_kelamin
 * @property string|null $tempat_lahir
 * @property string|null $tanggal_lahir
 * @property string|null $alamat
 * @property string|null $telepon
 */
class Mahasiswa extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%mahasiswa}}';
    }

    public function rules(): array
    {
        return [
            [['nim', 'nama', 'prodi_id', 'angkatan'], 'required'],
            [['prodi_id', 'angkatan', 'semester', 'user_id'], 'integer'],
            [['tanggal_lahir'], 'safe'],
            [['alamat'], 'string'],
            [['nim'], 'string', 'max' => 20],
            [['nama'], 'string', 'max' => 100],
            [['jenis_kelamin'], 'string', 'max' => 1],
            [['tempat_lahir'], 'string', 'max' => 100],
            [['telepon'], 'string', 'max' => 20],
            [['nim'], 'unique'],
            [['prodi_id'], 'exist', 'skipOnError' => true, 'targetClass' => Prodi::class, 'targetAttribute' => ['prodi_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'user_id' => 'Akun Pengguna',
            'nim' => 'NIM',
            'nama' => 'Nama Lengkap',
            'prodi_id' => 'Program Studi',
            'angkatan' => 'Angkatan',
            'semester' => 'Semester',
            'jenis_kelamin' => 'Jenis Kelamin',
            'tempat_lahir' => 'Tempat Lahir',
            'tanggal_lahir' => 'Tanggal Lahir',
            'alamat' => 'Alamat',
            'telepon' => 'Telepon',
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

    public function getKrs(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Krs::class, ['mahasiswa_id' => 'id']);
    }

    public function getNilais(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Nilai::class, ['mahasiswa_id' => 'id']);
    }

    public static function findByUserId(int $userId): ?self
    {
        return self::findOne(['user_id' => $userId]);
    }
}
