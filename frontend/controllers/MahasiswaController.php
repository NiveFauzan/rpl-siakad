<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\models\Jadwal;
use common\models\Krs;
use common\models\KrsDetail;
use common\models\Mahasiswa;
use common\models\Nilai;
use common\models\Presensi;
use common\models\TahunAjaran;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\Response;

/**
 * Controller untuk mahasiswa.
 */
class MahasiswaController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['mahasiswa'],
                    ],
                ],
            ],
        ];
    }

    /**
     * Mendapatkan data mahasiswa dari user yang sedang login.
     */
    private function getMahasiswa(): Mahasiswa
    {
        $mhs = Mahasiswa::findByUserId((int) Yii::$app->user->id);
        if ($mhs === null) {
            throw new ForbiddenHttpException('Data mahasiswa tidak ditemukan untuk akun ini.');
        }

        return $mhs;
    }

    /**
     * Pengisian KRS.
     */
    public function actionKrs(): string|Response
    {
        $mhs = $this->getMahasiswa();
        $tahunAktif = TahunAjaran::getAktif();

        if ($tahunAktif === null) {
            return $this->render('krs', ['mhs' => $mhs, 'krs' => null, 'jadwalTersedia' => [], 'tahunAktif' => null]);
        }

        // Cari atau buat KRS
        $krs = Krs::find()->where(['mahasiswa_id' => $mhs->id, 'tahun_ajaran_id' => $tahunAktif->id])->one();
        if ($krs === null) {
            $krs = new Krs();
            $krs->nomor = 'KRS-' . date('Y') . '-' . str_pad((string) $mhs->id, 4, '0', STR_PAD_LEFT);
            $krs->mahasiswa_id = $mhs->id;
            $krs->tahun_ajaran_id = $tahunAktif->id;
            $krs->semester = $mhs->semester;
            $krs->status = Krs::STATUS_DRAFT;
            $krs->tanggal = date('Y-m-d H:i:s');
            $krs->save();
        }

        // Jadwal tersedia sesuai prodi & semester mahasiswa
        $jadwalTersedia = Jadwal::find()
            ->with(['mataKuliah', 'dosen'])
            ->joinWith('mataKuliah')
            ->where(['mata_kuliah.prodi_id' => $mhs->prodi_id])
            ->andWhere(['<=', 'mata_kuliah.semester', $mhs->semester])
            ->andWhere(['jadwal.tahun_ajaran_id' => $tahunAktif->id])
            ->orderBy([Jadwal::orderByHariExpression('jadwal.hari'), 'jadwal.jam_mulai' => SORT_ASC])
            ->all();

        return $this->render('krs', [
            'mhs' => $mhs,
            'krs' => $krs,
            'jadwalTersedia' => $jadwalTersedia,
            'tahunAktif' => $tahunAktif,
        ]);
    }

    /**
     * Menambah mata kuliah (jadwal) ke KRS.
     */
    public function actionTambahMatkul(int $jadwal_id): Response
    {
        $mhs = $this->getMahasiswa();
        $krs = $this->getKrsAktif($mhs);

        if ($krs === null || !in_array($krs->status, [Krs::STATUS_DRAFT], true)) {
            Yii::$app->session->setFlash('error', 'KRS tidak dapat diubah.');

            return $this->redirect(['krs']);
        }

        $ada = KrsDetail::find()->where(['krs_id' => $krs->id, 'jadwal_id' => $jadwal_id])->exists();
        if (!$ada) {
            $detail = new KrsDetail();
            $detail->krs_id = $krs->id;
            $detail->jadwal_id = $jadwal_id;
            $detail->save();
            Yii::$app->session->setFlash('success', 'Mata kuliah berhasil ditambahkan ke KRS.');
        } else {
            Yii::$app->session->setFlash('info', 'Mata kuliah sudah ada di KRS.');
        }

        return $this->redirect(['krs']);
    }

    /**
     * Menghapus mata kuliah dari KRS.
     */
    public function actionHapusMatkul(int $jadwal_id): Response
    {
        $mhs = $this->getMahasiswa();
        $krs = $this->getKrsAktif($mhs);

        if ($krs !== null && in_array($krs->status, [Krs::STATUS_DRAFT], true)) {
            KrsDetail::deleteAll(['krs_id' => $krs->id, 'jadwal_id' => $jadwal_id]);
            Yii::$app->session->setFlash('success', 'Mata kuliah dihapus dari KRS.');
        }

        return $this->redirect(['krs']);
    }

    /**
     * Mengajukan KRS untuk diverifikasi.
     */
    public function actionSubmit(): Response
    {
        $mhs = $this->getMahasiswa();
        $krs = $this->getKrsAktif($mhs);

        if ($krs !== null && in_array($krs->status, [Krs::STATUS_DRAFT, Krs::STATUS_REJECTED], true)) {
            if ($krs->getKrsDetails()->count() === 0) {
                Yii::$app->session->setFlash('error', 'Tambahkan minimal satu mata kuliah sebelum mengajukan KRS.');
            } else {
                $krs->status = Krs::STATUS_SUBMITTED;
                $krs->tanggal = date('Y-m-d H:i:s');
                $krs->save(false);
                Yii::$app->session->setFlash('success', 'KRS berhasil diajukan untuk diverifikasi.');
            }
        }

        return $this->redirect(['krs']);
    }

    /**
     * Jadwal kuliah mahasiswa.
     */
    public function actionJadwal(): string
    {
        $mhs = $this->getMahasiswa();
        $tahunAktif = TahunAjaran::getAktif();
        $jadwal = [];

        if ($tahunAktif !== null) {
            $krs = Krs::find()->where(['mahasiswa_id' => $mhs->id, 'tahun_ajaran_id' => $tahunAktif->id])->one();
            if ($krs !== null) {
                $jadwal = $krs->getJadwals()->with(['mataKuliah', 'dosen'])->orderBy([Jadwal::orderByHariExpression(), 'jam_mulai' => SORT_ASC])->all();
            }
        }

        return $this->render('jadwal', ['mhs' => $mhs, 'jadwal' => $jadwal]);
    }

    /**
     * Nilai mahasiswa.
     */
    public function actionNilai(): string
    {
        $mhs = $this->getMahasiswa();
        $nilai = Nilai::find()->with(['mataKuliah', 'dosen'])->where(['mahasiswa_id' => $mhs->id])->orderBy(['id' => SORT_DESC])->all();

        $ipk = 0;
        $totalBobot = 0;
        $totalSks = 0;
        foreach ($nilai as $n) {
            $sks = (int) ($n->mataKuliah->sks ?? 0);
            $bobot = $this->bobotHuruf((string) $n->nilai_huruf);
            $totalBobot += $bobot * $sks;
            $totalSks += $sks;
        }
        if ($totalSks > 0) {
            $ipk = $totalBobot / $totalSks;
        }

        return $this->render('nilai', ['mhs' => $mhs, 'nilai' => $nilai, 'ipk' => round($ipk, 2)]);
    }

    /**
     * Presensi mahasiswa.
     */
    public function actionPresensi(): string
    {
        $mhs = $this->getMahasiswa();
        $presensi = Presensi::find()->with(['jadwal.mataKuliah'])->where(['mahasiswa_id' => $mhs->id])->orderBy(['tanggal' => SORT_DESC])->all();

        return $this->render('presensi', ['mhs' => $mhs, 'presensi' => $presensi]);
    }

    private function getKrsAktif(Mahasiswa $mhs): ?Krs
    {
        $tahunAktif = TahunAjaran::getAktif();
        if ($tahunAktif === null) {
            return null;
        }

        return Krs::find()->where(['mahasiswa_id' => $mhs->id, 'tahun_ajaran_id' => $tahunAktif->id])->one();
    }

    private function bobotHuruf(string $huruf): float
    {
        return match ($huruf) {
            'A' => 4.0,
            'B' => 3.0,
            'C' => 2.0,
            'D' => 1.0,
            default => 0.0,
        };
    }
}
