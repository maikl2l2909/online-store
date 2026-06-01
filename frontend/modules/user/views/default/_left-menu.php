<?php

/**
 * Created by PhpStorm.
 * User: ryhor
 * Date: 27.10.2018
 * Time: 19:20
 */

/* @var $ */

?>
<style>
    .left-menu div > i {
        width: 20px;
        height: 20px;
        color: rgb(236, 64, 122);
    }
    .left-menu a {
        color: #878787;
        width: calc(100% - 26px);
        padding-left: 20px;
        font-size: 16px;
        line-height: 1.4;
        font-weight: 500;
        cursor: pointer;
    }
    .left-menu a:hover {
        color: rgb(236, 64, 122);
    }
    .left-menu span i {
        font-size: 16px;
    }
</style>
<div class="left-menu col-md-3" style="padding-right: 0">
    <div>
        <div class="card">
            <div style="padding-bottom: 12px;">
                <div style="padding: 20px 12px 5px 24px; display: flex;">
                    <i class="material-icons">assignment</i>
                    <a href="<?= \yii\helpers\Url::to('/user/order/index') ?>">МОИ ЗАКАЗЫ<span style="margin-top: 1px;float: right;">
                            <i class="material-icons">arrow_forward_ios</i>
                        </span>
                    </a>
                </div>
            </div>
            <div style="padding-bottom: 12px;">
                <div style="padding: 20px 12px 5px 24px; display: flex;">
                    <i class="material-icons">person</i>
                    <a href="<?= \yii\helpers\Url::to('/user/default/index') ?>">МОИ ДАННЫЕ<span style="margin-top: 1px;float: right;">
                            <i class="material-icons">arrow_forward_ios</i>
                        </span>
                    </a>
                </div>
            </div>
            <div style="padding-bottom: 12px;">
                <div style="padding: 20px 12px 5px 24px; display: flex;">
                    <i class="material-icons">favorite</i>
                    <a href="<?= \yii\helpers\Url::to('/user/default/favorites') ?>">ОТЛОЖЕННЫЕ ТОВАРЫ<span style="margin-top: 1px;float: right;">
                            <i class="material-icons">arrow_forward_ios</i>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

