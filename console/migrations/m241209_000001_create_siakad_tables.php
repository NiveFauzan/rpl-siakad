<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * Membuat tabel-tabel utama SIAKAD (Sistem Informasi Akademik).
 */
class m241209_000001_create_siakad_tables extends Migration
{
    private const TABLE_OPTIONS = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';

    public function safeUp(): void
    {
        // Tambah kolom nama pada tabel user bawaan Yii2
        $this->addColumn('{{%user}}', 'nama', $this->string(255)->null()->after('username'));

        // Program Studi
        $this->createTable('{{%prodi}}', [
            'id' => $this->primaryKey(),
            'kode' => $this->string(10)->notNull()->unique(),
            'nama' => $this->string(100)->notNull(),
            'jenjang' => $this->string(10)->notNull()->defaultValue('S1'),
        ], self::TABLE_OPTIONS);

        // Mahasiswa
        $this->createTable('{{%mahasiswa}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->null(),
            'nim' => $this->string(20)->notNull()->unique(),
            'nama' => $this->string(100)->notNull(),
            'prodi_id' => $this->integer()->notNull(),
            'angkatan' => $this->integer()->notNull(),
            'semester' => $this->integer()->notNull()->defaultValue(1),
            'jenis_kelamin' => $this->string(1)->notNull()->defaultValue('L'),
            'tempat_lahir' => $this->string(100)->null(),
            'tanggal_lahir' => $this->date()->null(),
            'alamat' => $this->text()->null(),
            'telepon' => $this->string(20)->null(),
        ], self::TABLE_OPTIONS);

        // Dosen
        $this->createTable('{{%dosen}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->null(),
            'nidn' => $this->string(20)->notNull()->unique(),
            'nama' => $this->string(100)->notNull(),
            'prodi_id' => $this->integer()->notNull(),
            'gelar_depan' => $this->string(30)->null(),
            'gelar_belakang' => $this->string(30)->null(),
            'jenis_kelamin' => $this->string(1)->notNull()->defaultValue('L'),
            'alamat' => $this->text()->null(),
            'telepon' => $this->string(20)->null(),
            'email' => $this->string(100)->null(),
        ], self::TABLE_OPTIONS);

        // Tahun Ajaran
        $this->createTable('{{%tahun_ajaran}}', [
            'id' => $this->primaryKey(),
            'nama' => $this->string(20)->notNull(),
            'semester' => $this->string(10)->notNull()->defaultValue('Ganjil'),
            'status' => $this->string(10)->notNull()->defaultValue('aktif'),
        ], self::TABLE_OPTIONS);

        // Mata Kuliah
        $this->createTable('{{%mata_kuliah}}', [
            'id' => $this->primaryKey(),
            'kode' => $this->string(20)->notNull()->unique(),
            'nama' => $this->string(150)->notNull(),
            'sks' => $this->integer()->notNull()->defaultValue(3),
            'semester' => $this->integer()->notNull()->defaultValue(1),
            'prodi_id' => $this->integer()->notNull(),
            'jenis' => $this->string(20)->notNull()->defaultValue('Teori'),
        ], self::TABLE_OPTIONS);

        // Jadwal Perkuliahan
        $this->createTable('{{%jadwal}}', [
            'id' => $this->primaryKey(),
            'mata_kuliah_id' => $this->integer()->notNull(),
            'dosen_id' => $this->integer()->notNull(),
            'tahun_ajaran_id' => $this->integer()->notNull(),
            'kelas' => $this->string(10)->notNull()->defaultValue('A'),
            'hari' => $this->string(10)->notNull(),
            'jam_mulai' => $this->time()->notNull(),
            'jam_selesai' => $this->time()->notNull(),
            'ruang' => $this->string(20)->notNull(),
            'kapasitas' => $this->integer()->notNull()->defaultValue(40),
        ], self::TABLE_OPTIONS);

        // KRS (Kartu Rencana Studi)
        $this->createTable('{{%krs}}', [
            'id' => $this->primaryKey(),
            'nomor' => $this->string(30)->notNull()->unique(),
            'mahasiswa_id' => $this->integer()->notNull(),
            'tahun_ajaran_id' => $this->integer()->notNull(),
            'semester' => $this->integer()->notNull(),
            'status' => $this->string(20)->notNull()->defaultValue('draft'),
            'tanggal' => $this->dateTime()->null(),
        ], self::TABLE_OPTIONS);

        // Detail KRS
        $this->createTable('{{%krs_detail}}', [
            'id' => $this->primaryKey(),
            'krs_id' => $this->integer()->notNull(),
            'jadwal_id' => $this->integer()->notNull(),
        ], self::TABLE_OPTIONS);

        // Nilai
        $this->createTable('{{%nilai}}', [
            'id' => $this->primaryKey(),
            'mahasiswa_id' => $this->integer()->notNull(),
            'jadwal_id' => $this->integer()->notNull(),
            'mata_kuliah_id' => $this->integer()->notNull(),
            'tahun_ajaran_id' => $this->integer()->notNull(),
            'dosen_id' => $this->integer()->notNull(),
            'nilai_angka' => $this->decimal(5, 2)->null(),
            'nilai_huruf' => $this->string(2)->null(),
        ], self::TABLE_OPTIONS);

        // Presensi
        $this->createTable('{{%presensi}}', [
            'id' => $this->primaryKey(),
            'jadwal_id' => $this->integer()->notNull(),
            'mahasiswa_id' => $this->integer()->notNull(),
            'pertemuan_ke' => $this->integer()->notNull()->defaultValue(1),
            'tanggal' => $this->date()->notNull(),
            'status' => $this->string(10)->notNull()->defaultValue('hadir'),
            'keterangan' => $this->string(255)->null(),
        ], self::TABLE_OPTIONS);

        // Foreign keys
        $this->addForeignKey('fk-mahasiswa-user_id', '{{%mahasiswa}}', 'user_id', '{{%user}}', 'id', 'SET NULL', 'CASCADE');
        $this->addForeignKey('fk-mahasiswa-prodi_id', '{{%mahasiswa}}', 'prodi_id', '{{%prodi}}', 'id', 'RESTRICT', 'CASCADE');

        $this->addForeignKey('fk-dosen-user_id', '{{%dosen}}', 'user_id', '{{%user}}', 'id', 'SET NULL', 'CASCADE');
        $this->addForeignKey('fk-dosen-prodi_id', '{{%dosen}}', 'prodi_id', '{{%prodi}}', 'id', 'RESTRICT', 'CASCADE');

        $this->addForeignKey('fk-mata_kuliah-prodi_id', '{{%mata_kuliah}}', 'prodi_id', '{{%prodi}}', 'id', 'RESTRICT', 'CASCADE');

        $this->addForeignKey('fk-jadwal-mata_kuliah_id', '{{%jadwal}}', 'mata_kuliah_id', '{{%mata_kuliah}}', 'id', 'RESTRICT', 'CASCADE');
        $this->addForeignKey('fk-jadwal-dosen_id', '{{%jadwal}}', 'dosen_id', '{{%dosen}}', 'id', 'RESTRICT', 'CASCADE');
        $this->addForeignKey('fk-jadwal-tahun_ajaran_id', '{{%jadwal}}', 'tahun_ajaran_id', '{{%tahun_ajaran}}', 'id', 'RESTRICT', 'CASCADE');

        $this->addForeignKey('fk-krs-mahasiswa_id', '{{%krs}}', 'mahasiswa_id', '{{%mahasiswa}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-krs-tahun_ajaran_id', '{{%krs}}', 'tahun_ajaran_id', '{{%tahun_ajaran}}', 'id', 'RESTRICT', 'CASCADE');

        $this->addForeignKey('fk-krs_detail-krs_id', '{{%krs_detail}}', 'krs_id', '{{%krs}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-krs_detail-jadwal_id', '{{%krs_detail}}', 'jadwal_id', '{{%jadwal}}', 'id', 'RESTRICT', 'CASCADE');

        $this->addForeignKey('fk-nilai-mahasiswa_id', '{{%nilai}}', 'mahasiswa_id', '{{%mahasiswa}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-nilai-jadwal_id', '{{%nilai}}', 'jadwal_id', '{{%jadwal}}', 'id', 'RESTRICT', 'CASCADE');
        $this->addForeignKey('fk-nilai-mata_kuliah_id', '{{%nilai}}', 'mata_kuliah_id', '{{%mata_kuliah}}', 'id', 'RESTRICT', 'CASCADE');
        $this->addForeignKey('fk-nilai-tahun_ajaran_id', '{{%nilai}}', 'tahun_ajaran_id', '{{%tahun_ajaran}}', 'id', 'RESTRICT', 'CASCADE');
        $this->addForeignKey('fk-nilai-dosen_id', '{{%nilai}}', 'dosen_id', '{{%dosen}}', 'id', 'RESTRICT', 'CASCADE');

        $this->addForeignKey('fk-presensi-jadwal_id', '{{%presensi}}', 'jadwal_id', '{{%jadwal}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-presensi-mahasiswa_id', '{{%presensi}}', 'mahasiswa_id', '{{%mahasiswa}}', 'id', 'CASCADE', 'CASCADE');

        // Index untuk pencarian cepat
        $this->createIndex('idx-mahasiswa-nim', '{{%mahasiswa}}', 'nim');
        $this->createIndex('idx-dosen-nidn', '{{%dosen}}', 'nidn');
        $this->createIndex('idx-mata_kuliah-kode', '{{%mata_kuliah}}', 'kode');
        $this->createIndex('idx-jadwal-hari', '{{%jadwal}}', 'hari');
        $this->createIndex('idx-krs-status', '{{%krs}}', 'status');
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%presensi}}');
        $this->dropTable('{{%nilai}}');
        $this->dropTable('{{%krs_detail}}');
        $this->dropTable('{{%krs}}');
        $this->dropTable('{{%jadwal}}');
        $this->dropTable('{{%mata_kuliah}}');
        $this->dropTable('{{%tahun_ajaran}}');
        $this->dropTable('{{%dosen}}');
        $this->dropTable('{{%mahasiswa}}');
        $this->dropTable('{{%prodi}}');
        $this->dropColumn('{{%user}}', 'nama');
    }
}
