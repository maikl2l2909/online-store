<?php

/* @var $this \yii\web\View */
/* @var $barcode string */
/* @var $operationHistory array */

$this->title = 'Отслеживание трек-номера: ' . $barcode;

/** @todo Вынести в отдельный файл */
$css = <<<CSS
.timeline {
    position: relative;
    margin:0 0 30px 0;
    padding:0;
    list-style:none
}
.timeline:before{
    content:'';
    position:absolute;
    top:0;
    bottom:0;
    width:4px;
    background:#ddd;
    left:31px;
    margin:0;
    border-radius:2px
}
.timeline>li{
    position:relative;
    margin-right:10px;
    margin-bottom:15px
}
.timeline>li:before,.timeline>li:after{
    content:" ";
    display:table
}
.timeline>li:after{
    clear:both
}
.timeline>li>.timeline-item{
    /*-webkit-box-shadow:0 1px 1px rgba(0,0,0,0.1);
    box-shadow:0 1px 1px rgba(0,0,0,0.1);
    border-radius:3px;*/
    margin-top:0;
    background:#fff;
    color:#444;
    margin-left:60px;
    margin-right:15px;
    padding:0;
    position:relative
}
.timeline>li>.timeline-item>.time{
    color:#999;
    float:right;
    padding:10px;
    font-size:12px
}
.timeline>li>.timeline-item>.timeline-header{
    margin:0;
    color:#555;
    /*border-bottom:1px solid #f4f4f4;*/
    padding:10px;
    font-size:16px;
    line-height:1.1
}
.timeline>li>.timeline-item>.timeline-header>a{
    font-weight:600
}
.timeline>li>.timeline-item>.timeline-body,.timeline>li>.timeline-item>.timeline-footer{
    padding:10px
}
.timeline>li>.fa,.timeline>li>.glyphicon,.timeline>li>.ion{
    width:30px;
    height:30px;
    font-size:15px;
    line-height:30px;
    position:absolute;
    color:#666;
    background:#d2d6de;
    border-radius:50%;
    text-align:center;
    left:18px;
    top:0
}
.timeline>.time-label>span{
    font-weight:600;
    padding:5px;
    display:inline-block;
    background-color:#fff;
    border-radius:4px
}
.timeline-inverse>li>.timeline-item{
    background:#f0f0f0;
    border:1px solid #ddd;
    -webkit-box-shadow:none;
    box-shadow:none
}
.timeline-inverse>li>.timeline-item>.timeline-header{
    border-bottom-color:#ddd
}
CSS;

$this->registerCss($css);
?>

<div class="row">
    <div class="col-md-12">
        <h1><?= $this->title ?></h2>
        <br>
        <ul class="timeline">
            <?php foreach ($operationHistory['OperationHistoryData']['historyRecord'] as $record) { ?>
                <li class="time-label">
                    <span><?= date('d.m.Y H:i:s', strtotime($record['OperationParameters']['OperDate'])) ?></span>
                </li>
                
                <li>
                    <div class="timeline-item">
                        <!--<span class="time"><i class="fa fa-clock-o"></i> 5 часов назад</span>-->
                        
                        <h3 class="timeline-header">
                            <?= $record['OperationParameters']['OperAttr']['Name'] ?>
                        </h3>
                        
                        <div class="timeline-body">
                            <?= $record['OperationParameters']['OperType']['Name'] ?>
                            <br>
                            <?= $record['AddressParameters']['OperationAddress']['Index'] ?>
                            <?= $record['AddressParameters']['OperationAddress']['Description'] ?>
                        </div>
                        
                        <!--<div class="timeline-footer">...</div>-->
                    </div>
                </li>
            <?php } ?>
            
            <li>
                <i class="fa fa-clock-o"></i>
            </li>
        </ul>
    </div>
</div>
