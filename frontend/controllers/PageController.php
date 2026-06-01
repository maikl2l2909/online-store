<?php
/**
 * Created by PhpStorm.
 * User: zein
 * Date: 7/4/14
 * Time: 2:01 PM
 */

namespace frontend\controllers;

use frontend\models\SPOrganizationForm;
use Yii;
use common\models\Page;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class PageController extends Controller
{
    public function actionView($slug)
    {
        $modelForm = new SPOrganizationForm();
        $post = Yii::$app->request->post();

        if ($modelForm->load($post)) {
            if ($modelForm->sendEmail()) {
                Yii::$app->getSession()->setFlash('alert', [
                    'body'   => 'Заявка отправлена. Наш менеджер свяжется с Вами в ближайшее время!',
                    'options'=>['class'=>'alert-success']
                ]);
                return $this->refresh();
            } else {
                Yii::$app->getSession()->setFlash('alert', [
                    'body'    => 'Возникла проблема с подачей заявки!',
                    'options' => ['class'=>'alert-danger']
                ]);
            }
        }

        $model = Page::find()->where(['slug'=>$slug, 'status'=>Page::STATUS_PUBLISHED])->one();
        if (!$model) {
            throw new NotFoundHttpException(Yii::t('frontend', 'Page not found'));
        }

        $viewFile = $model->view ?: 'view';
        return $this->render($viewFile, [
            'model'     => $model,
            'modelForm' => $modelForm,
        ]);
    }
}
