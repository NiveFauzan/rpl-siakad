<?php

declare(strict_types=1);

namespace backend\controllers;

use yii\filters\AccessControl;
use yii\web\Controller;

/**
 * Base controller untuk panel backend (Admin Akademik & Kaprodi).
 *
 * Akses dibatasi lewat AccessControl (RBAC):
 * - Tamu (guest) akan diarahkan ke halaman login.
 * - Pengguna non-admin/kaprodi akan ditolak (403).
 */
class BaseController extends Controller
{
    /**
     * Daftar role yang diizinkan mengakses controller.
     * @var string[]
     */
    public array $allowedRoles = ['admin', 'kaprodi'];

    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => $this->allowedRoles,
                    ],
                ],
            ],
        ];
    }
}
