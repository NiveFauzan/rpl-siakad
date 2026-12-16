<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * Menambahkan permission RBAC untuk verifikasi pengajuan akun.
 *
 * Dipisah dari migrasi init_rbac karena migrasi tersebut sudah dijalankan
 * pada instalasi yang lebih lama.
 */
class m261216_000002_add_pengajuan_permission extends Migration
{
    public function safeUp(): void
    {
        $auth = Yii::$app->authManager;

        if ($auth->getPermission('kelola-pengajuan') === null) {
            $permission = $auth->createPermission('kelola-pengajuan');
            $permission->description = 'Memverifikasi pengajuan akun mahasiswa dan dosen';
            $auth->add($permission);
        }

        $permission = $auth->getPermission('kelola-pengajuan');
        $admin = $auth->getRole('admin');

        if ($permission !== null && $admin !== null && !$auth->hasChild($admin, $permission)) {
            $auth->addChild($admin, $permission);
        }
    }

    public function safeDown(): void
    {
        $auth = Yii::$app->authManager;

        $permission = $auth->getPermission('kelola-pengajuan');
        $admin = $auth->getRole('admin');

        if ($permission !== null && $admin !== null && $auth->hasChild($admin, $permission)) {
            $auth->removeChild($admin, $permission);
        }

        if ($permission !== null) {
            $auth->remove($permission);
        }
    }
}
