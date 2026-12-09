<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveRecord;

/**
 * Model Detail KRS.
 *
 * @property int $id
 * @property int $krs_id
 * @property int $jadwal_id
 */
class KrsDetail extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%krs_detail}}';
    }

    public function rules(): array
    {
        return [
            [['krs_id', 'jadwal_id'], 'required'],
            [['krs_id', 'jadwal_id'], 'integer'],
            [['krs_id'], 'exist', 'skipOnError' => true, 'targetClass' => Krs::class, 'targetAttribute' => ['krs_id' => 'id']],
            [['jadwal_id'], 'exist', 'skipOnError' => true, 'targetClass' => Jadwal::class, 'targetAttribute' => ['jadwal_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'krs_id' => 'KRS',
            'jadwal_id' => 'Jadwal',
        ];
    }

    public function getKrs(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Krs::class, ['id' => 'krs_id']);
    }

    public function getJadwal(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Jadwal::class, ['id' => 'jadwal_id']);
    }
}
