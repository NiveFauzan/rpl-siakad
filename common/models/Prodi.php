<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveRecord;

/**
 * Model Program Studi.
 *
 * @property int $id
 * @property string $kode
 * @property string $nama
 * @property string $jenjang
 */
class Prodi extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%prodi}}';
    }

    public function rules(): array
    {
        return [
            [['kode', 'nama', 'jenjang'], 'required'],
            [['kode'], 'string', 'max' => 10],
            [['nama'], 'string', 'max' => 100],
            [['jenjang'], 'string', 'max' => 10],
            [['kode'], 'unique'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'kode' => 'Kode',
            'nama' => 'Nama Program Studi',
            'jenjang' => 'Jenjang',
        ];
    }

    public function getMahasiswas(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Mahasiswa::class, ['prodi_id' => 'id']);
    }

    public function getDosens(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Dosen::class, ['prodi_id' => 'id']);
    }

    public function getMataKuliahs(): \yii\db\ActiveQuery
    {
        return $this->hasMany(MataKuliah::class, ['prodi_id' => 'id']);
    }

    public function getLabel(): string
    {
        return $this->kode . ' - ' . $this->nama;
    }
}
