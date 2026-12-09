<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\User;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Manajemen pengguna (khusus Admin Akademik).
 */
class UserController extends BaseController
{
    public array $allowedRoles = ['admin'];

    public function actionIndex(): string
    {
        $dataProvider = new ActiveDataProvider([
            'query' => User::find()->orderBy(['id' => SORT_ASC]),
            'pagination' => ['pageSize' => 20],
        ]);

        return $this->render('index', ['dataProvider' => $dataProvider]);
    }

    public function actionCreate(): string|Response
    {
        $model = new User();
        $model->scenario = 'create';

        if ($model->load(Yii::$app->request->post())) {
            $role = (string) Yii::$app->request->post('role', 'mahasiswa');
            $password = (string) Yii::$app->request->post('password', '');

            if ($model->validate() && $password !== '') {
                $model->setPassword($password);
                $model->generateAuthKey();
                $model->status = User::STATUS_ACTIVE;
                if ($model->save()) {
                    $auth = Yii::$app->authManager;
                    $auth->revokeAll($model->id);
                    if (($r = $auth->getRole($role)) !== null) {
                        $auth->assign($r, $model->id);
                    }
                    Yii::$app->session->setFlash('success', 'Pengguna berhasil ditambahkan.');

                    return $this->redirect(['index']);
                }
            } elseif ($password === '') {
                $model->addError('password', 'Password wajib diisi.');
            }
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post())) {
            $role = (string) Yii::$app->request->post('role', '');
            $password = (string) Yii::$app->request->post('password', '');

            if ($password !== '') {
                $model->setPassword($password);
            }

            if ($model->save()) {
                if ($role !== '') {
                    $auth = Yii::$app->authManager;
                    $auth->revokeAll($model->id);
                    if (($r = $auth->getRole($role)) !== null) {
                        $auth->assign($r, $model->id);
                    }
                }
                Yii::$app->session->setFlash('success', 'Pengguna berhasil diperbarui.');

                return $this->redirect(['index']);
            }
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete(int $id): Response
    {
        if ($id === (int) Yii::$app->user->id) {
            Yii::$app->session->setFlash('error', 'Anda tidak dapat menghapus akun sendiri.');
        } else {
            $this->findModel($id)->delete();
            Yii::$app->session->setFlash('success', 'Pengguna berhasil dihapus.');
        }

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): User
    {
        if (($model = User::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Data tidak ditemukan.');
    }
}
