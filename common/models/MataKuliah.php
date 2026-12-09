<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveRecord;

/**
 * Model Mata Kuliah.
 *
 * @property int $id
 * @property string $kode
 * @property string $nama
 * @property int $sks
 * @property int $semester
 * @property int $prodi_id
 * @property string $jenis
 */
class MataKuliah extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%mata_kuliah}}';
    }

    public function rules(): array
    {
        return [
            [['kode', 'nama', 'sks', 'semester', 'prodi_id'], 'required'],
            [['sks', 'semester', 'prodi_id'], 'integer'],
            [['kode'], 'string', 'max' => 20],
            [['nama'], 'string', 'max' => 150],
            [['jenis'], 'string', 'max' => 20],
            [['kode'], 'unique'],
            [['prodi_id'], 'exist', 'skipOnError' => true, 'targetClass' => Prodi::class, 'targetAttribute' => ['prodi_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'kode' => 'Kode MK',
            'nama' => 'Nama Mata Kuliah',
            'sks' => 'SKS',
            'semester' => 'Semester',
            'prodi_id' => 'Program Studi',
            'jenis' => 'Jenis',
        ];
    }

    public function getProdi(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Prodi::class, ['id' => 'prodi_id']);
    }

    public function getJadwals(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Jadwal::class, ['mata_kuliah_id' => 'id']);
    }

    public function getLabel(): string
    {
        return $this->kode . ' - ' . $this->nama;
    }
}
