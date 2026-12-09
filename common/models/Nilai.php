<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveRecord;

/**
 * Model Nilai.
 *
 * @property int $id
 * @property int $mahasiswa_id
 * @property int $jadwal_id
 * @property int $mata_kuliah_id
 * @property int $tahun_ajaran_id
 * @property int $dosen_id
 * @property string|null $nilai_angka
 * @property string|null $nilai_huruf
 */
class Nilai extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%nilai}}';
    }

    public function rules(): array
    {
        return [
            [['mahasiswa_id', 'jadwal_id', 'mata_kuliah_id', 'tahun_ajaran_id', 'dosen_id'], 'required'],
            [['mahasiswa_id', 'jadwal_id', 'mata_kuliah_id', 'tahun_ajaran_id', 'dosen_id'], 'integer'],
            [['nilai_angka'], 'number', 'min' => 0, 'max' => 100],
            [['nilai_huruf'], 'string', 'max' => 2],
            [['mahasiswa_id'], 'exist', 'skipOnError' => true, 'targetClass' => Mahasiswa::class, 'targetAttribute' => ['mahasiswa_id' => 'id']],
            [['jadwal_id'], 'exist', 'skipOnError' => true, 'targetClass' => Jadwal::class, 'targetAttribute' => ['jadwal_id' => 'id']],
            [['mata_kuliah_id'], 'exist', 'skipOnError' => true, 'targetClass' => MataKuliah::class, 'targetAttribute' => ['mata_kuliah_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'mahasiswa_id' => 'Mahasiswa',
            'jadwal_id' => 'Jadwal',
            'mata_kuliah_id' => 'Mata Kuliah',
            'tahun_ajaran_id' => 'Tahun Ajaran',
            'dosen_id' => 'Dosen',
            'nilai_angka' => 'Nilai Angka',
            'nilai_huruf' => 'Nilai Huruf',
        ];
    }

    public function getMahasiswa(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Mahasiswa::class, ['id' => 'mahasiswa_id']);
    }

    public function getJadwal(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Jadwal::class, ['id' => 'jadwal_id']);
    }

    public function getMataKuliah(): \yii\db\ActiveQuery
    {
        return $this->hasOne(MataKuliah::class, ['id' => 'mata_kuliah_id']);
    }

    public function getDosen(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Dosen::class, ['id' => 'dosen_id']);
    }

    /**
     * Konversi nilai angka menjadi huruf.
     */
    public static function angkaKeHuruf(?float $angka): string
    {
        if ($angka === null) {
            return '-';
        }
        if ($angka >= 80) {
            return 'A';
        }
        if ($angka >= 68) {
            return 'B';
        }
        if ($angka >= 56) {
            return 'C';
        }
        if ($angka >= 45) {
            return 'D';
        }

        return 'E';
    }
}
