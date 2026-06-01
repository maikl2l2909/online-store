<?php ?>
<div class="row">
    <?php echo $this->render('_left-menu') ?>
    <div class="col-md-9">
        <div class="card">

            <div class="card-header card-header-rose card-header-icon">
                <div class="card-icon"><i class="material-icons">favorite</i></div>
                <h1 class="card-title">Отложенные товары</h1>
                <p class="card-category">Товаров: <?php /*echo $dataProvider->getTotalCount() */?></p>
            </div>

            <div class="card-body">
                <?php echo $this->render('@frontend/views/product/_grid', [
                    'products' => $products,
                ]) ?>
            </div>
        </div>
    </div>
</div>