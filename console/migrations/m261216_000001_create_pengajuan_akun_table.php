<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * Membuat tabel pengajuan akun (klaim akun mahasiswa/dosen).
 *
 * Pengajuan disimpan terpisah dari tabel user agar Admin Akademik dapat
 * memverifikasi identitas sebelum akun benar-benar dibuat.
 */
class m261216_000001_create_pengajuan_akun_table extends Migration
{
    private const TABLE_OPTIONS = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';

    public function safeUp(): void
    {
        $this->createTable('{{%pengajuan_akun}}', [
            'id' => $this->primaryKey(),
            'tipe' => $this->string(10)->notNull(),
            'identitas' => $this->string(20)->notNull(),
            'nama' => $this->string(100)->notNull(),
            'email' => $this->string(100)->notNull(),
            'username' => $this->string(32)->notNull(),
            'password_hash' => $this->string(255)->notNull(),
            'status' => $this->string(12)->notNull()->defaultValue('pending'),
            'catatan' => $this->text()->null(),
            'reviewed_by' => $this->integer()->null(),
            'reviewed_at' => $this->integer()->null(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], self::TABLE_OPTIONS);

        $this->addForeignKey(
            'fk-pengajuan_akun-reviewed_by',
            '{{%pengajuan_akun}}',
            'reviewed_by',
            '{{%user}}',
            'id',
            'SET NULL',
            'CASCADE',
        );

        $this->createIndex('idx-pengajuan_akun-status', '{{%pengajuan_akun}}', 'status');
        $this->createIndex('idx-pengajuan_akun-identitas', '{{%pengajuan_akun}}', ['tipe', 'identitas']);
        $this->createIndex('idx-pengajuan_akun-username', '{{%pengajuan_akun}}', 'username');
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%pengajuan_akun}}');
    }
}
