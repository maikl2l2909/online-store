<?php
/**
 * @var $this yii\web\View
 */
?>
<?php $this->beginContent('@shipper/views/layouts/common.php'); ?>
    <div class="box">
        <div class="box-body">
            <?php echo $content ?>
        </div>
    </div>
    
    <?php try {
        echo \yii\bootstrap\Alert::widget([
            'body' => 'Отправьте свои идеи по улучшению кабинета поставщика на нашу почту <b>modnajamoda.by@gmail.com</b>',
            'options' => [
                'style' => 'background-color: #d9edf7;'
                    . 'border-color: #bce8f1;'
                    . 'color: #31708f;',
            ],
        ]);
    } catch (Exception $e) {
    } ?>

    <div id="lightbox" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <button type="button" class="close hidden" data-dismiss="modal" aria-hidden="true">×</button>
            <div class="modal-content">
                <div class="modal-body">
                    <img src="" alt="" />
                </div>
            </div>
        </div>
    </div>
<?php $this->endContent(); ?>