<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveRecord;

/**
 * Model KRS (Kartu Rencana Studi).
 *
 * @property int $id
 * @property string $nomor
 * @property int $mahasiswa_id
 * @property int $tahun_ajaran_id
 * @property int $semester
 * @property string $status
 * @property string|null $tanggal
 */
class Krs extends ActiveRecord
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_SUBMITTED = 'submitted';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public static function tableName(): string
    {
        return '{{%krs}}';
    }

    public function rules(): array
    {
        return [
            [['mahasiswa_id', 'tahun_ajaran_id', 'semester'], 'required'],
            [['mahasiswa_id', 'tahun_ajaran_id', 'semester'], 'integer'],
            [['tanggal'], 'safe'],
            [['nomor'], 'string', 'max' => 30],
            [['status'], 'string', 'max' => 20],
            [['nomor'], 'unique'],
            [['mahasiswa_id'], 'exist', 'skipOnError' => true, 'targetClass' => Mahasiswa::class, 'targetAttribute' => ['mahasiswa_id' => 'id']],
            [['tahun_ajaran_id'], 'exist', 'skipOnError' => true, 'targetClass' => TahunAjaran::class, 'targetAttribute' => ['tahun_ajaran_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'nomor' => 'Nomor KRS',
            'mahasiswa_id' => 'Mahasiswa',
            'tahun_ajaran_id' => 'Tahun Ajaran',
            'semester' => 'Semester',
            'status' => 'Status',
            'tanggal' => 'Tanggal',
        ];
    }

    public function getMahasiswa(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Mahasiswa::class, ['id' => 'mahasiswa_id']);
    }

    public function getTahunAjaran(): \yii\db\ActiveQuery
    {
        return $this->hasOne(TahunAjaran::class, ['id' => 'tahun_ajaran_id']);
    }

    public function getKrsDetails(): \yii\db\ActiveQuery
    {
        return $this->hasMany(KrsDetail::class, ['krs_id' => 'id']);
    }

    public function getJadwals(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Jadwal::class, ['id' => 'jadwal_id'])->via('krsDetails');
    }

    public function getTotalSks(): int
    {
        $total = 0;
        foreach ($this->jadwals as $jadwal) {
            $total += $jadwal->mataKuliah->sks ?? 0;
        }

        return $total;
    }

    public static function statusLabels(): array
    {
        return [
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_SUBMITTED => 'Diajukan',
            self::STATUS_APPROVED => 'Disetujui',
            self::STATUS_REJECTED => 'Ditolak',
        ];
    }

    public function getStatusLabel(): string
    {
        return self::statusLabels()[$this->status] ?? $this->status;
    }
}
