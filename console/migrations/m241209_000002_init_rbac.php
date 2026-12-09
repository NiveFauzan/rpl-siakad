<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * Inisialisasi RBAC: role dan permission SIAKAD.
 * Catatan: jalankan setelah tabel auth (m140506_102106_rbac_init) dibuat.
 */
class m241209_000002_init_rbac extends Migration
{
    public function safeUp(): void
    {
        $auth = Yii::$app->authManager;

        // ---------- Permissions ----------
        $kelolaUser = $auth->createPermission('kelola-user');
        $kelolaUser->description = 'Mengelola akun pengguna';
        $auth->add($kelolaUser);

        $kelolaAkademik = $auth->createPermission('kelola-akademik');
        $kelolaAkademik->description = 'Mengelola data master akademik (prodi, mahasiswa, dosen, mata kuliah, tahun ajaran)';
        $auth->add($kelolaAkademik);

        $kelolaJadwal = $auth->createPermission('kelola-jadwal');
        $kelolaJadwal->description = 'Mengelola jadwal perkuliahan';
        $auth->add($kelolaJadwal);

        $kelolaKrs = $auth->createPermission('kelola-krs');
        $kelolaKrs->description = 'Memverifikasi dan menyetujui KRS';
        $auth->add($kelolaKrs);

        $isiKrs = $auth->createPermission('isi-krs');
        $isiKrs->description = 'Mengisi KRS';
        $auth->add($isiKrs);

        $inputNilai = $auth->createPermission('input-nilai');
        $inputNilai->description = 'Menginput nilai mahasiswa';
        $auth->add($inputNilai);

        $inputPresensi = $auth->createPermission('input-presensi');
        $inputPresensi->description = 'Mengelola presensi mahasiswa';
        $auth->add($inputPresensi);

        $laporan = $auth->createPermission('laporan');
        $laporan->description = 'Melihat laporan akademik';
        $auth->add($laporan);

        // ---------- Roles ----------
        $admin = $auth->createRole('admin');
        $admin->description = 'Admin Akademik';
        $auth->add($admin);

        $kaprodi = $auth->createRole('kaprodi');
        $kaprodi->description = 'Kepala Program Studi';
        $auth->add($kaprodi);

        $dosen = $auth->createRole('dosen');
        $dosen->description = 'Dosen';
        $auth->add($dosen);

        $mahasiswa = $auth->createRole('mahasiswa');
        $mahasiswa->description = 'Mahasiswa';
        $auth->add($mahasiswa);

        // ---------- Assign permissions ke role ----------
        // Admin: semua hak akses
        $auth->addChild($admin, $kelolaUser);
        $auth->addChild($admin, $kelolaAkademik);
        $auth->addChild($admin, $kelolaJadwal);
        $auth->addChild($admin, $kelolaKrs);
        $auth->addChild($admin, $laporan);
        $auth->addChild($admin, $inputNilai);
        $auth->addChild($admin, $inputPresensi);
        $auth->addChild($admin, $isiKrs);

        // Kaprodi: kelola master, jadwal, verifikasi KRS, laporan
        $auth->addChild($kaprodi, $kelolaAkademik);
        $auth->addChild($kaprodi, $kelolaJadwal);
        $auth->addChild($kaprodi, $kelolaKrs);
        $auth->addChild($kaprodi, $laporan);

        // Dosen: input nilai dan presensi
        $auth->addChild($dosen, $inputNilai);
        $auth->addChild($dosen, $inputPresensi);

        // Mahasiswa: isi KRS
        $auth->addChild($mahasiswa, $isiKrs);
    }

    public function safeDown(): void
    {
        $auth = Yii::$app->authManager;

        foreach (['mahasiswa', 'dosen', 'kaprodi', 'admin'] as $role) {
            $r = $auth->getRole($role);
            if ($r !== null) {
                $auth->remove($r);
            }
        }

        foreach (['laporan', 'input-presensi', 'input-nilai', 'isi-krs', 'kelola-krs', 'kelola-jadwal', 'kelola-akademik', 'kelola-user'] as $perm) {
            $p = $auth->getPermission($perm);
            if ($p !== null) {
                $auth->remove($p);
            }
        }
    }
}
