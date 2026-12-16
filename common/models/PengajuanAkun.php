<?php

declare(strict_types=1);

namespace common\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * Model Pengajuan Akun (klaim akun mahasiswa/dosen).
 *
 * Pengajuan tidak langsung membuat akun. Admin Akademik memverifikasi lebih
 * dulu, lalu sistem membuat User dengan role sesuai jenis pemohon.
 *
 * @property int $id
 * @property string $tipe
 * @property string $identitas
 * @property string $nama
 * @property string $email
 * @property string $username
 * @property string $password_hash
 * @property string $status
 * @property string|null $catatan
 * @property int|null $reviewed_by
 * @property int|null $reviewed_at
 * @property int $created_at
 * @property int $updated_at
 */
class PengajuanAkun extends ActiveRecord
{
    public const TIPE_MAHASISWA = 'mahasiswa';
    public const TIPE_DOSEN = 'dosen';

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public static function tableName(): string
    {
        return '{{%pengajuan_akun}}';
    }

    public function behaviors(): array
    {
        return [
            TimestampBehavior::class,
        ];
    }

    public function rules(): array
    {
        return [
            [['tipe', 'identitas', 'nama', 'email', 'username', 'password_hash'], 'required'],
            [['tipe'], 'in', 'range' => [self::TIPE_MAHASISWA, self::TIPE_DOSEN]],
            [['status'], 'in', 'range' => [self::STATUS_PENDING, self::STATUS_APPROVED, self::STATUS_REJECTED]],
            [['email'], 'email'],
            [['catatan'], 'string'],
            [['reviewed_by', 'reviewed_at', 'created_at', 'updated_at'], 'integer'],
            [['nama'], 'string', 'max' => 100],
            [['identitas'], 'string', 'max' => 20],
            [['username'], 'string', 'max' => 32],
            [['email'], 'string', 'max' => 100],
            [['reviewed_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['reviewed_by' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'tipe' => 'Jenis Pemohon',
            'identitas' => 'NIM / NIDN',
            'nama' => 'Nama Lengkap',
            'email' => 'Email',
            'username' => 'Username',
            'status' => 'Status',
            'catatan' => 'Catatan',
            'reviewed_by' => 'Diverifikasi Oleh',
            'reviewed_at' => 'Waktu Verifikasi',
            'created_at' => 'Diajukan Pada',
            'updated_at' => 'Diperbarui Pada',
        ];
    }

    public function getReviewer(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'reviewed_by']);
    }

    public static function statusLabels(): array
    {
        return [
            self::STATUS_PENDING => 'Menunggu',
            self::STATUS_APPROVED => 'Disetujui',
            self::STATUS_REJECTED => 'Ditolak',
        ];
    }

    public static function tipeLabels(): array
    {
        return [
            self::TIPE_MAHASISWA => 'Mahasiswa',
            self::TIPE_DOSEN => 'Dosen',
        ];
    }

    public function getStatusLabel(): string
    {
        return self::statusLabels()[$this->status] ?? $this->status;
    }

    public function getTipeLabel(): string
    {
        return self::tipeLabels()[$this->tipe] ?? $this->tipe;
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Jumlah pengajuan yang masih menunggu verifikasi.
     */
    public static function findPendingCount(): int
    {
        return (int) static::find()->where(['status' => self::STATUS_PENDING])->count();
    }

    /**
     * Mencari data master (mahasiswa/dosen) yang diklaim pengajuan ini.
     */
    public function resolveMaster(): Mahasiswa|Dosen|null
    {
        return match ($this->tipe) {
            self::TIPE_MAHASISWA => Mahasiswa::findOne(['nim' => $this->identitas]),
            self::TIPE_DOSEN => Dosen::findOne(['nidn' => $this->identitas]),
            default => null,
        };
    }
}
