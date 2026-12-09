<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * Data awal (seed) untuk SIAKAD.
 */
class m241209_000003_seed_data extends Migration
{
    public function safeUp(): void
    {
        $auth = Yii::$app->authManager;
        $security = Yii::$app->security;
        $db = Yii::$app->db;
        $now = time();

        // ---------- Program Studi ----------
        $db->createCommand()->batchInsert('{{%prodi}}', ['kode', 'nama', 'jenjang'], [
            ['IF', 'Informatika', 'S1'],
            ['SI', 'Sistem Informasi', 'S1'],
            ['TI', 'Teknik Informatika', 'D3'],
        ])->execute();

        // ---------- Tahun Ajaran ----------
        $db->createCommand()->batchInsert('{{%tahun_ajaran}}', ['nama', 'semester', 'status'], [
            ['2026/2027', 'Ganjil', 'aktif'],
            ['2026/2027', 'Genap', 'nonaktif'],
        ])->execute();

        // ---------- User + Role ----------
        $users = [
            ['admin', 'Administrator Akademik', 'admin', 'admin123'],
            ['kaprodi', 'Kepala Program Studi', 'kaprodi', 'kaprodi123'],
            ['dosen1', 'Dosen Informatika 1', 'dosen', 'dosen123'],
            ['dosen2', 'Dosen Sistem Informasi 1', 'dosen', 'dosen123'],
            ['mhs1', 'Mahasiswa Informatika 1', 'mahasiswa', 'mhs123'],
            ['mhs2', 'Mahasiswa Informatika 2', 'mahasiswa', 'mhs123'],
            ['mhs3', 'Mahasiswa Sistem Informasi 1', 'mahasiswa', 'mhs123'],
            ['mhs4', 'Mahasiswa Sistem Informasi 2', 'mahasiswa', 'mhs123'],
        ];

        $userIds = [];
        foreach ($users as [$username, $nama, $role, $password]) {
            $db->createCommand()->insert('{{%user}}', [
                'username' => $username,
                'nama' => $nama,
                'auth_key' => $security->generateRandomString(),
                'password_hash' => $security->generatePasswordHash($password),
                'email' => $username . '@siakad.ac.id',
                'status' => 10,
                'created_at' => $now,
                'updated_at' => $now,
            ])->execute();
            $userId = (int) $db->getLastInsertID();
            $userIds[$username] = $userId;
            $auth->assign($auth->getRole($role), $userId);
        }

        // ---------- Dosen ----------
        $dosen = [
            ['user_id' => $userIds['dosen1'], 'nidn' => '0011223301', 'nama' => 'Dr. Andi Wijaya', 'prodi_id' => 1, 'gelar_depan' => 'Dr.', 'gelar_belakang' => 'M.Kom.', 'jenis_kelamin' => 'L', 'alamat' => 'Bandung', 'telepon' => '0812000001', 'email' => 'andi.wijaya@siakad.ac.id'],
            ['user_id' => $userIds['dosen2'], 'nidn' => '0011223302', 'nama' => 'Siti Rahayu', 'prodi_id' => 2, 'gelar_depan' => null, 'gelar_belakang' => 'M.T.', 'jenis_kelamin' => 'P', 'alamat' => 'Jakarta', 'telepon' => '0812000002', 'email' => 'siti.rahayu@siakad.ac.id'],
        ];
        $db->createCommand()->batchInsert('{{%dosen}}', ['user_id', 'nidn', 'nama', 'prodi_id', 'gelar_depan', 'gelar_belakang', 'jenis_kelamin', 'alamat', 'telepon', 'email'], $dosen)->execute();

        // ---------- Mahasiswa ----------
        $mahasiswa = [
            ['user_id' => $userIds['mhs1'], 'nim' => '20240001', 'nama' => 'Budi Santoso', 'prodi_id' => 1, 'angkatan' => 2024, 'semester' => 3, 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '2006-01-15', 'alamat' => 'Jl. Merdeka No. 1', 'telepon' => '0813000001'],
            ['user_id' => $userIds['mhs2'], 'nim' => '20240002', 'nama' => 'Dewi Lestari', 'prodi_id' => 1, 'angkatan' => 2024, 'semester' => 3, 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Surabaya', 'tanggal_lahir' => '2006-03-22', 'alamat' => 'Jl. Sudirman No. 2', 'telepon' => '0813000002'],
            ['user_id' => $userIds['mhs3'], 'nim' => '20240003', 'nama' => 'Rudi Hartono', 'prodi_id' => 2, 'angkatan' => 2024, 'semester' => 3, 'jenis_kelamin' => 'L', 'tempat_lahir' => 'Yogyakarta', 'tanggal_lahir' => '2006-05-10', 'alamat' => 'Jl. Malioboro No. 3', 'telepon' => '0813000003'],
            ['user_id' => $userIds['mhs4'], 'nim' => '20240004', 'nama' => 'Sari Puspita', 'prodi_id' => 2, 'angkatan' => 2024, 'semester' => 3, 'jenis_kelamin' => 'P', 'tempat_lahir' => 'Medan', 'tanggal_lahir' => '2006-07-08', 'alamat' => 'Jl. Gatot Subroto No. 4', 'telepon' => '0813000004'],
        ];
        $db->createCommand()->batchInsert('{{%mahasiswa}}', ['user_id', 'nim', 'nama', 'prodi_id', 'angkatan', 'semester', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'alamat', 'telepon'], $mahasiswa)->execute();

        // ---------- Mata Kuliah ----------
        $mataKuliah = [
            ['kode' => 'IF101', 'nama' => 'Pemrograman Dasar', 'sks' => 3, 'semester' => 3, 'prodi_id' => 1, 'jenis' => 'Teori'],
            ['kode' => 'IF102', 'nama' => 'Struktur Data', 'sks' => 3, 'semester' => 3, 'prodi_id' => 1, 'jenis' => 'Teori'],
            ['kode' => 'IF103', 'nama' => 'Basis Data', 'sks' => 4, 'semester' => 3, 'prodi_id' => 1, 'jenis' => 'Praktikum'],
            ['kode' => 'IF104', 'nama' => 'Rekayasa Perangkat Lunak', 'sks' => 3, 'semester' => 3, 'prodi_id' => 1, 'jenis' => 'Teori'],
            ['kode' => 'SI101', 'nama' => 'Sistem Informasi Manajemen', 'sks' => 3, 'semester' => 3, 'prodi_id' => 2, 'jenis' => 'Teori'],
            ['kode' => 'SI102', 'nama' => 'Analisis Proses Bisnis', 'sks' => 3, 'semester' => 3, 'prodi_id' => 2, 'jenis' => 'Teori'],
        ];
        $db->createCommand()->batchInsert('{{%mata_kuliah}}', ['kode', 'nama', 'sks', 'semester', 'prodi_id', 'jenis'], $mataKuliah)->execute();

        // ---------- Jadwal ----------
        $jadwal = [
            ['mata_kuliah_id' => 1, 'dosen_id' => 1, 'tahun_ajaran_id' => 1, 'kelas' => 'A', 'hari' => 'Senin', 'jam_mulai' => '08:00:00', 'jam_selesai' => '10:00:00', 'ruang' => 'Lab 1', 'kapasitas' => 40],
            ['mata_kuliah_id' => 2, 'dosen_id' => 1, 'tahun_ajaran_id' => 1, 'kelas' => 'A', 'hari' => 'Selasa', 'jam_mulai' => '10:00:00', 'jam_selesai' => '12:00:00', 'ruang' => 'R 201', 'kapasitas' => 40],
            ['mata_kuliah_id' => 3, 'dosen_id' => 1, 'tahun_ajaran_id' => 1, 'kelas' => 'A', 'hari' => 'Rabu', 'jam_mulai' => '13:00:00', 'jam_selesai' => '16:00:00', 'ruang' => 'Lab 2', 'kapasitas' => 40],
            ['mata_kuliah_id' => 4, 'dosen_id' => 1, 'tahun_ajaran_id' => 1, 'kelas' => 'A', 'hari' => 'Kamis', 'jam_mulai' => '08:00:00', 'jam_selesai' => '10:00:00', 'ruang' => 'R 202', 'kapasitas' => 40],
            ['mata_kuliah_id' => 5, 'dosen_id' => 2, 'tahun_ajaran_id' => 1, 'kelas' => 'A', 'hari' => 'Senin', 'jam_mulai' => '10:00:00', 'jam_selesai' => '12:00:00', 'ruang' => 'R 101', 'kapasitas' => 40],
            ['mata_kuliah_id' => 6, 'dosen_id' => 2, 'tahun_ajaran_id' => 1, 'kelas' => 'A', 'hari' => 'Jumat', 'jam_mulai' => '08:00:00', 'jam_selesai' => '10:00:00', 'ruang' => 'R 102', 'kapasitas' => 40],
        ];
        $db->createCommand()->batchInsert('{{%jadwal}}', ['mata_kuliah_id', 'dosen_id', 'tahun_ajaran_id', 'kelas', 'hari', 'jam_mulai', 'jam_selesai', 'ruang', 'kapasitas'], $jadwal)->execute();

        // ---------- KRS mahasiswa 1 (mhs1) ----------
        $db->createCommand()->insert('{{%krs}}', [
            'nomor' => 'KRS-2026-0001',
            'mahasiswa_id' => 1,
            'tahun_ajaran_id' => 1,
            'semester' => 3,
            'status' => 'submitted',
            'tanggal' => date('Y-m-d H:i:s'),
        ])->execute();
        $krsId = (int) $db->getLastInsertID();
        $db->createCommand()->batchInsert('{{%krs_detail}}', ['krs_id', 'jadwal_id'], [
            [$krsId, 1],
            [$krsId, 2],
            [$krsId, 3],
            [$krsId, 4],
        ])->execute();

        // ---------- Nilai contoh ----------
        $nilai = [
            ['mahasiswa_id' => 1, 'jadwal_id' => 1, 'mata_kuliah_id' => 1, 'tahun_ajaran_id' => 1, 'dosen_id' => 1, 'nilai_angka' => 85.00, 'nilai_huruf' => 'A'],
            ['mahasiswa_id' => 1, 'jadwal_id' => 2, 'mata_kuliah_id' => 2, 'tahun_ajaran_id' => 1, 'dosen_id' => 1, 'nilai_angka' => 78.50, 'nilai_huruf' => 'B'],
            ['mahasiswa_id' => 2, 'jadwal_id' => 1, 'mata_kuliah_id' => 1, 'tahun_ajaran_id' => 1, 'dosen_id' => 1, 'nilai_angka' => 70.00, 'nilai_huruf' => 'B'],
        ];
        $db->createCommand()->batchInsert('{{%nilai}}', ['mahasiswa_id', 'jadwal_id', 'mata_kuliah_id', 'tahun_ajaran_id', 'dosen_id', 'nilai_angka', 'nilai_huruf'], $nilai)->execute();

        // ---------- Presensi contoh ----------
        $presensi = [
            ['jadwal_id' => 1, 'mahasiswa_id' => 1, 'pertemuan_ke' => 1, 'tanggal' => '2026-12-01', 'status' => 'hadir', 'keterangan' => null],
            ['jadwal_id' => 1, 'mahasiswa_id' => 1, 'pertemuan_ke' => 2, 'tanggal' => '2026-12-08', 'status' => 'hadir', 'keterangan' => null],
            ['jadwal_id' => 1, 'mahasiswa_id' => 2, 'pertemuan_ke' => 1, 'tanggal' => '2026-12-01', 'status' => 'izin', 'keterangan' => 'Sakit'],
            ['jadwal_id' => 1, 'mahasiswa_id' => 2, 'pertemuan_ke' => 2, 'tanggal' => '2026-12-08', 'status' => 'hadir', 'keterangan' => null],
        ];
        $db->createCommand()->batchInsert('{{%presensi}}', ['jadwal_id', 'mahasiswa_id', 'pertemuan_ke', 'tanggal', 'status', 'keterangan'], $presensi)->execute();
    }

    public function safeDown(): void
    {
        $db = Yii::$app->db;
        $db->createCommand()->delete('{{%presensi}}')->execute();
        $db->createCommand()->delete('{{%nilai}}')->execute();
        $db->createCommand()->delete('{{%krs_detail}}')->execute();
        $db->createCommand()->delete('{{%krs}}')->execute();
        $db->createCommand()->delete('{{%jadwal}}')->execute();
        $db->createCommand()->delete('{{%mata_kuliah}}')->execute();
        $db->createCommand()->delete('{{%mahasiswa}}')->execute();
        $db->createCommand()->delete('{{%dosen}}')->execute();
        $db->createCommand()->delete('{{%tahun_ajaran}}')->execute();
        $db->createCommand()->delete('{{%prodi}}')->execute();
        $db->createCommand()->delete('{{%auth_assignment}}')->execute();
        $db->createCommand()->delete('{{%user}}', ['like', 'username', ['admin', 'kaprodi', 'dosen', 'mhs'], false])->execute();
    }
}
