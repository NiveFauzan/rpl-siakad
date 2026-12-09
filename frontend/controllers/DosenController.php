<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\models\Dosen;
use common\models\Jadwal;
use common\models\Krs;
use common\models\KrsDetail;
use common\models\Mahasiswa;
use common\models\Nilai;
use common\models\Presensi;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Controller untuk dosen.
 */
class DosenController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['dosen'],
                    ],
                ],
            ],
        ];
    }

    private function getDosen(): Dosen
    {
        $dosen = Dosen::findByUserId((int) Yii::$app->user->id);
        if ($dosen === null) {
            throw new ForbiddenHttpException('Data dosen tidak ditemukan untuk akun ini.');
        }

        return $dosen;
    }

    /**
     * Jadwal mengajar dosen.
     */
    public function actionJadwal(): string
    {
        $dosen = $this->getDosen();
        $jadwal = Jadwal::find()->with(['mataKuliah', 'tahunAjaran'])->where(['dosen_id' => $dosen->id])->orderBy([Jadwal::orderByHariExpression(), 'jam_mulai' => SORT_ASC])->all();

        return $this->render('jadwal', ['dosen' => $dosen, 'jadwal' => $jadwal]);
    }

    /**
     * Input presensi.
     */
    public function actionPresensi(): string|Response
    {
        $dosen = $this->getDosen();
        $jadwalList = Jadwal::find()->with(['mataKuliah'])->where(['dosen_id' => $dosen->id])->all();

        $jadwalId = (int) Yii::$app->request->get('jadwal_id', 0);
        $pertemuan = (int) Yii::$app->request->get('pertemuan_ke', 1);
        $tanggal = (string) Yii::$app->request->get('tanggal', date('Y-m-d'));

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();
            $jadwalId = (int) ($post['jadwal_id'] ?? 0);
            $pertemuan = (int) ($post['pertemuan_ke'] ?? 1);
            $tanggal = (string) ($post['tanggal'] ?? date('Y-m-d'));
            $statuses = $post['status'] ?? [];

            foreach ($statuses as $mhsId => $status) {
                $presensi = Presensi::find()->where([
                    'jadwal_id' => $jadwalId,
                    'mahasiswa_id' => (int) $mhsId,
                    'pertemuan_ke' => $pertemuan,
                ])->one();

                if ($presensi === null) {
                    $presensi = new Presensi();
                    $presensi->jadwal_id = $jadwalId;
                    $presensi->mahasiswa_id = (int) $mhsId;
                    $presensi->pertemuan_ke = $pertemuan;
                }
                $presensi->tanggal = $tanggal;
                $presensi->status = $status;
                $presensi->save();
            }

            Yii::$app->session->setFlash('success', 'Presensi pertemuan ke-' . $pertemuan . ' berhasil disimpan.');

            return $this->redirect(['presensi', 'jadwal_id' => $jadwalId, 'pertemuan_ke' => $pertemuan, 'tanggal' => $tanggal]);
        }

        $mahasiswaList = [];
        $presensiExisting = [];
        if ($jadwalId > 0) {
            $mahasiswaList = $this->getMahasiswaByJadwal($jadwalId);
            $presensiExisting = Presensi::find()
                ->where(['jadwal_id' => $jadwalId, 'pertemuan_ke' => $pertemuan])
                ->indexBy('mahasiswa_id')
                ->all();
        }

        return $this->render('presensi', [
            'dosen' => $dosen,
            'jadwalList' => $jadwalList,
            'mahasiswaList' => $mahasiswaList,
            'presensiExisting' => $presensiExisting,
            'jadwalId' => $jadwalId,
            'pertemuan' => $pertemuan,
            'tanggal' => $tanggal,
        ]);
    }

    /**
     * Input nilai.
     */
    public function actionNilai(): string|Response
    {
        $dosen = $this->getDosen();
        $jadwalList = Jadwal::find()->with(['mataKuliah'])->where(['dosen_id' => $dosen->id])->all();

        $jadwalId = (int) Yii::$app->request->get('jadwal_id', 0);

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();
            $jadwalId = (int) ($post['jadwal_id'] ?? 0);
            $nilaiPost = $post['nilai'] ?? [];

            $jadwal = Jadwal::findOne($jadwalId);
            foreach ($nilaiPost as $mhsId => $angka) {
                if ($angka === '' || $angka === null) {
                    continue;
                }
                $nilai = Nilai::find()->where(['jadwal_id' => $jadwalId, 'mahasiswa_id' => (int) $mhsId])->one();
                if ($nilai === null) {
                    $nilai = new Nilai();
                    $nilai->jadwal_id = $jadwalId;
                    $nilai->mahasiswa_id = (int) $mhsId;
                    $nilai->mata_kuliah_id = $jadwal->mata_kuliah_id ?? 0;
                    $nilai->tahun_ajaran_id = $jadwal->tahun_ajaran_id ?? 0;
                    $nilai->dosen_id = $dosen->id;
                }
                $nilai->nilai_angka = (float) $angka;
                $nilai->nilai_huruf = Nilai::angkaKeHuruf((float) $angka);
                $nilai->save();
            }

            Yii::$app->session->setFlash('success', 'Nilai berhasil disimpan.');

            return $this->redirect(['nilai', 'jadwal_id' => $jadwalId]);
        }

        $mahasiswaList = [];
        $nilaiExisting = [];
        if ($jadwalId > 0) {
            $mahasiswaList = $this->getMahasiswaByJadwal($jadwalId);
            $nilaiExisting = Nilai::find()
                ->where(['jadwal_id' => $jadwalId])
                ->indexBy('mahasiswa_id')
                ->all();
        }

        return $this->render('nilai', [
            'dosen' => $dosen,
            'jadwalList' => $jadwalList,
            'mahasiswaList' => $mahasiswaList,
            'nilaiExisting' => $nilaiExisting,
            'jadwalId' => $jadwalId,
        ]);
    }

    /**
     * Mendapatkan daftar mahasiswa yang mengambil jadwal tertentu.
     */
    private function getMahasiswaByJadwal(int $jadwalId): array
    {
        $mhsIds = KrsDetail::find()
            ->joinWith('krs')
            ->where(['krs_detail.jadwal_id' => $jadwalId])
            ->andWhere(['krs.status' => [Krs::STATUS_APPROVED, Krs::STATUS_SUBMITTED]])
            ->select('krs.mahasiswa_id')
            ->column();

        if (empty($mhsIds)) {
            return [];
        }

        return Mahasiswa::find()->where(['id' => $mhsIds])->orderBy(['nim' => SORT_ASC])->all();
    }
}
