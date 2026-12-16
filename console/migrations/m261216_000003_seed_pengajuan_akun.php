<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * Contoh data pengajuan akun untuk keperluan demo dan pengujian.
 *
 * Menambahkan beberapa mahasiswa/dosen yang belum memiliki akun, lalu
 * membuat pengajuan dengan status yang bervariasi.
 */
class m261216_000003_seed_pengajuan_akun extends Migration
{
    public function safeUp(): void
    {
        $db = Yii::$app->db;
        $security = Yii::$app->security;
        $auth = Yii::$app->authManager;
        $now = time();

        // ---------- Mahasiswa & dosen tanpa akun ----------
        $db->createCommand()->batchInsert('{{%mahasiswa}}', ['nim', 'nama', 'prodi_id', 'angkatan', 'semester', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'alamat', 'telepon'], [
            ['20240005', 'Fajar Nugroho', 1, 2024, 3, 'L', 'Bandung', '2006-02-11', 'Jl. Cihampelas No. 21', '0813000005'],
            ['20240006', 'Nadia Safitri', 2, 2024, 3, 'P', 'Bogor', '2006-04-27', 'Jl. Pajajaran No. 8', '0813000006'],
            ['20240007', 'Yoga Pratama', 1, 2024, 3, 'L', 'Cimahi', '2006-09-03', 'Jl. Gatot Subroto No. 77', '0813000007'],
        ])->execute();

        $db->createCommand()->batchInsert('{{%dosen}}', ['nidn', 'nama', 'prodi_id', 'gelar_depan', 'gelar_belakang', 'jenis_kelamin', 'alamat', 'telepon', 'email'], [
            ['0011223303', 'Rina Kartika', 1, null, 'M.Kom.', 'P', 'Bandung', '0812000003', 'rina.kartika@siakad.ac.id'],
            ['0011223304', 'Bayu Pratama', 2, null, 'M.T.', 'L', 'Jakarta', '0812000004', 'bayu.pratama@siakad.ac.id'],
        ])->execute();

        $mahasiswaIds = [];
        foreach (['20240005', '20240006', '20240007'] as $nim) {
            $id = (int) (new \yii\db\Query())
                ->select('id')
                ->from('{{%mahasiswa}}')
                ->where(['nim' => $nim])
                ->scalar($db);
            $mahasiswaIds[$nim] = $id;
        }

        $dosenIds = [];
        foreach (['0011223303', '0011223304'] as $nidn) {
            $dosenIds[$nidn] = (int) (new \yii\db\Query())
                ->select('id')
                ->from('{{%dosen}}')
                ->where(['nidn' => $nidn])
                ->scalar($db);
        }

        // ---------- Pengajuan disetujui: akun untuk Nadia ----------
        $db->createCommand()->insert('{{%user}}', [
            'username' => 'mhs005',
            'nama' => 'Nadia Safitri',
            'auth_key' => $security->generateRandomString(),
            'password_hash' => $security->generatePasswordHash('mhs123'),
            'email' => 'nadia.safitri@student.siakad.ac.id',
            'status' => 10,
            'created_at' => $now,
            'updated_at' => $now,
        ])->execute();
        $nadiaUserId = (int) $db->getLastInsertID();
        $auth->assign($auth->getRole('mahasiswa'), $nadiaUserId);

        $db->createCommand()->update('{{%mahasiswa}}', ['user_id' => $nadiaUserId], ['id' => $mahasiswaIds['20240006']])->execute();

        // ---------- Pengajuan (pending, disetujui, ditolak) ----------
        $pengajuan = [
            [
                'tipe' => 'mahasiswa',
                'identitas' => '20240005',
                'nama' => 'Fajar Nugroho',
                'email' => 'fajar.nugroho@student.siakad.ac.id',
                'username' => '20240005',
                'password_hash' => $security->generatePasswordHash('mahasiswa123'),
                'status' => 'pending',
                'catatan' => null,
                'reviewed_by' => null,
                'reviewed_at' => null,
                'created_at' => $now - 7200,
                'updated_at' => $now - 7200,
            ],
            [
                'tipe' => 'dosen',
                'identitas' => '0011223303',
                'nama' => 'Rina Kartika',
                'email' => 'rina.kartika@siakad.ac.id',
                'username' => '0011223303',
                'password_hash' => $security->generatePasswordHash('dosen123'),
                'status' => 'pending',
                'catatan' => null,
                'reviewed_by' => null,
                'reviewed_at' => null,
                'created_at' => $now - 3600,
                'updated_at' => $now - 3600,
            ],
            [
                'tipe' => 'mahasiswa',
                'identitas' => '20240007',
                'nama' => 'Yoga Pratama',
                'email' => 'yoga.pratama@student.siakad.ac.id',
                'username' => '20240007',
                'password_hash' => $security->generatePasswordHash('mahasiswa123'),
                'status' => 'pending',
                'catatan' => null,
                'reviewed_by' => null,
                'reviewed_at' => null,
                'created_at' => $now - 900,
                'updated_at' => $now - 900,
            ],
            [
                'tipe' => 'mahasiswa',
                'identitas' => '20240006',
                'nama' => 'Nadia Safitri',
                'email' => 'nadia.safitri@student.siakad.ac.id',
                'username' => 'mhs005',
                'password_hash' => $security->generatePasswordHash('mhs123'),
                'status' => 'approved',
                'catatan' => null,
                'reviewed_by' => 1,
                'reviewed_at' => $now - 86400,
                'created_at' => $now - 172800,
                'updated_at' => $now - 86400,
            ],
            [
                'tipe' => 'dosen',
                'identitas' => '0011223304',
                'nama' => 'Bayu Pratama',
                'email' => 'bayu.pratama@siakad.ac.id',
                'username' => '0011223304',
                'password_hash' => $security->generatePasswordHash('dosen123'),
                'status' => 'rejected',
                'catatan' => 'Email institusi belum terverifikasi. Silakan ajukan ulang dengan email resmi prodi.',
                'reviewed_by' => 1,
                'reviewed_at' => $now - 43200,
                'created_at' => $now - 86400,
                'updated_at' => $now - 43200,
            ],
        ];

        foreach ($pengajuan as $row) {
            $db->createCommand()->insert('{{%pengajuan_akun}}', $row)->execute();
        }
    }

    public function safeDown(): void
    {
        $db = Yii::$app->db;

        $db->createCommand()->delete('{{%pengajuan_akun}}')->execute();

        $nadiaUserId = (int) (new \yii\db\Query())
            ->select('user_id')
            ->from('{{%mahasiswa}}')
            ->where(['nim' => '20240006'])
            ->scalar($db);

        $db->createCommand()->update('{{%mahasiswa}}', ['user_id' => null], ['nim' => '20240006'])->execute();

        if ($nadiaUserId > 0) {
            Yii::$app->authManager->revokeAll($nadiaUserId);
            $db->createCommand()->delete('{{%user}}', ['id' => $nadiaUserId])->execute();
        }

        $db->createCommand()->delete('{{%mahasiswa}}', ['nim' => ['20240005', '20240006', '20240007']])->execute();
        $db->createCommand()->delete('{{%dosen}}', ['nidn' => ['0011223303', '0011223304']])->execute();
    }
}
