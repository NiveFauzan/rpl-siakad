<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\Dosen;
use common\models\Jadwal;
use common\models\Mahasiswa;
use common\models\Nilai;
use common\models\Presensi;
use common\models\Prodi;
use Yii;
use yii\data\ActiveDataProvider;

/**
 * Laporan akademik.
 */
class LaporanController extends BaseController
{
    public function actionNilai(): string
    {
        $query = Nilai::find()->with(['mahasiswa.prodi', 'mataKuliah', 'dosen'])->orderBy(['mahasiswa_id' => SORT_ASC, 'mata_kuliah_id' => SORT_ASC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 50],
        ]);

        return $this->render('nilai', ['dataProvider' => $dataProvider]);
    }

    public function actionPresensi(): string
    {
        $query = Presensi::find()->with(['mahasiswa', 'jadwal.mataKuliah'])->orderBy(['tanggal' => SORT_DESC, 'id' => SORT_DESC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 50],
        ]);

        return $this->render('presensi', ['dataProvider' => $dataProvider]);
    }

    public function actionRekapMahasiswa(): string
    {
        $prodis = Prodi::find()->with(['mahasiswas'])->orderBy(['kode' => SORT_ASC])->all();

        return $this->render('rekap-mahasiswa', ['prodis' => $prodis]);
    }
}
