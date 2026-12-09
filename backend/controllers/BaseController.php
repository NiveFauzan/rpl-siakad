<?php

declare(strict_types=1);

namespace backend\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;

/**
 * Base controller untuk panel backend (Admin Akademik & Kaprodi).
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

    public function beforeAction($action): bool
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        if (Yii::$app->user->isGuest) {
            return true;
        }

        $role = Yii::$app->user->identity->getPrimaryRole();
        if (!in_array($role, $this->allowedRoles, true)) {
            throw new ForbiddenHttpException('Anda tidak memiliki akses ke halaman ini.');
        }

        return true;
    }
}
