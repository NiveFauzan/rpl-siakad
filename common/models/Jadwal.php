<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveRecord;

/**
 * Model Jadwal Perkuliahan.
 *
 * @property int $id
 * @property int $mata_kuliah_id
 * @property int $dosen_id
 * @property int $tahun_ajaran_id
 * @property string $kelas
 * @property string $hari
 * @property string $jam_mulai
 * @property string $jam_selesai
 * @property string $ruang
 * @property int $kapasitas
 */
class Jadwal extends ActiveRecord
{
    public const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    public static function tableName(): string
    {
        return '{{%jadwal}}';
    }

    public function rules(): array
    {
        return [
            [['mata_kuliah_id', 'dosen_id', 'tahun_ajaran_id', 'hari', 'jam_mulai', 'jam_selesai', 'ruang'], 'required'],
            [['mata_kuliah_id', 'dosen_id', 'tahun_ajaran_id', 'kapasitas'], 'integer'],
            [['jam_mulai', 'jam_selesai'], 'safe'],
            [['kelas'], 'string', 'max' => 10],
            [['hari'], 'string', 'max' => 10],
            [['ruang'], 'string', 'max' => 20],
            [['mata_kuliah_id'], 'exist', 'skipOnError' => true, 'targetClass' => MataKuliah::class, 'targetAttribute' => ['mata_kuliah_id' => 'id']],
            [['dosen_id'], 'exist', 'skipOnError' => true, 'targetClass' => Dosen::class, 'targetAttribute' => ['dosen_id' => 'id']],
            [['tahun_ajaran_id'], 'exist', 'skipOnError' => true, 'targetClass' => TahunAjaran::class, 'targetAttribute' => ['tahun_ajaran_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'mata_kuliah_id' => 'Mata Kuliah',
            'dosen_id' => 'Dosen',
            'tahun_ajaran_id' => 'Tahun Ajaran',
            'kelas' => 'Kelas',
            'hari' => 'Hari',
            'jam_mulai' => 'Jam Mulai',
            'jam_selesai' => 'Jam Selesai',
            'ruang' => 'Ruang',
            'kapasitas' => 'Kapasitas',
        ];
    }

    public function getMataKuliah(): \yii\db\ActiveQuery
    {
        return $this->hasOne(MataKuliah::class, ['id' => 'mata_kuliah_id']);
    }

    public function getDosen(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Dosen::class, ['id' => 'dosen_id']);
    }

    public function getTahunAjaran(): \yii\db\ActiveQuery
    {
        return $this->hasOne(TahunAjaran::class, ['id' => 'tahun_ajaran_id']);
    }

    public function getKrsDetails(): \yii\db\ActiveQuery
    {
        return $this->hasMany(KrsDetail::class, ['jadwal_id' => 'id']);
    }

    public function getJam(): string
    {
        return substr((string) $this->jam_mulai, 0, 5) . ' - ' . substr((string) $this->jam_selesai, 0, 5);
    }

    /**
     * Ekspresi SQL untuk mengurutkan berdasarkan urutan hari (Senin..Sabtu),
     * memanfaatkan fungsi FIELD() pada MySQL.
     *
     * @param string $column nama kolom hari (default `hari`)
     * @param bool $desc urutkan menurun
     */
    public static function orderByHariExpression(string $column = 'hari', bool $desc = false): \yii\db\Expression
    {
        $days = "'" . implode("','", self::HARI) . "'";

        return new \yii\db\Expression("FIELD($column, $days)" . ($desc ? ' DESC' : ' ASC'));
    }
}
