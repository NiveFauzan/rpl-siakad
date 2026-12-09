<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveRecord;

/**
 * Model Tahun Ajaran.
 *
 * @property int $id
 * @property string $nama
 * @property string $semester
 * @property string $status
 */
class TahunAjaran extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%tahun_ajaran}}';
    }

    public function rules(): array
    {
        return [
            [['nama', 'semester'], 'required'],
            [['nama'], 'string', 'max' => 20],
            [['semester'], 'string', 'max' => 10],
            [['status'], 'string', 'max' => 10],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'nama' => 'Tahun Ajaran',
            'semester' => 'Semester',
            'status' => 'Status',
        ];
    }

    public function getLabel(): string
    {
        return $this->nama . ' ' . $this->semester;
    }

    public static function getAktif(): ?self
    {
        return self::findOne(['status' => 'aktif']);
    }
}
