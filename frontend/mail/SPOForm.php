<h1>Заявка от организатора СП</h1>
<p>ФИО: <?php echo $form->fio ?></p>
<p>Город: <?php echo $form->city ?></p>
<p>Тел.: <?php echo $form->phone ?></p>
<p>Email: <?php echo $form->email ?></p>
<p>Работаю через:
    <?php
    switch ($form->job) {
        case 0:
            echo "Форумы";
            break;
        case 1:
            echo "Соц.сети";
            break;
    }
    ?>
</p>
<p>Планируемое число заказов(ед. в месяц): <?php echo $form->ordersCount ?></p>