<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveRecord;

/**
 * Model Presensi.
 *
 * @property int $id
 * @property int $jadwal_id
 * @property int $mahasiswa_id
 * @property int $pertemuan_ke
 * @property string $tanggal
 * @property string $status
 * @property string|null $keterangan
 */
class Presensi extends ActiveRecord
{
    public const STATUS_HADIR = 'hadir';
    public const STATUS_IZIN = 'izin';
    public const STATUS_SAKIT = 'sakit';
    public const STATUS_ALPHA = 'alpha';

    public static function tableName(): string
    {
        return '{{%presensi}}';
    }

    public function rules(): array
    {
        return [
            [['jadwal_id', 'mahasiswa_id', 'pertemuan_ke', 'tanggal', 'status'], 'required'],
            [['jadwal_id', 'mahasiswa_id', 'pertemuan_ke'], 'integer'],
            [['tanggal'], 'safe'],
            [['status'], 'string', 'max' => 10],
            [['keterangan'], 'string', 'max' => 255],
            [['jadwal_id'], 'exist', 'skipOnError' => true, 'targetClass' => Jadwal::class, 'targetAttribute' => ['jadwal_id' => 'id']],
            [['mahasiswa_id'], 'exist', 'skipOnError' => true, 'targetClass' => Mahasiswa::class, 'targetAttribute' => ['mahasiswa_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'jadwal_id' => 'Jadwal',
            'mahasiswa_id' => 'Mahasiswa',
            'pertemuan_ke' => 'Pertemuan Ke',
            'tanggal' => 'Tanggal',
            'status' => 'Status',
            'keterangan' => 'Keterangan',
        ];
    }

    public function getJadwal(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Jadwal::class, ['id' => 'jadwal_id']);
    }

    public function getMahasiswa(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Mahasiswa::class, ['id' => 'mahasiswa_id']);
    }

    public static function statusLabels(): array
    {
        return [
            self::STATUS_HADIR => 'Hadir',
            self::STATUS_IZIN => 'Izin',
            self::STATUS_SAKIT => 'Sakit',
            self::STATUS_ALPHA => 'Alpha',
        ];
    }

    public function getStatusLabel(): string
    {
        return self::statusLabels()[$this->status] ?? $this->status;
    }
}
