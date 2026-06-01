<?php

namespace common\enums;

use yii2mod\enum\helpers\BaseEnum;

class CourierStatus extends BaseEnum
{
    /**
     * @see https://prnt.sc/j79hwk
     */
    const NOT_IN_STOCK = 1;
    const ORDERED = 8;
    const RESERVE = 9;
    const TAKE_AWAY = 10;
    const REMOVE_RESERVE = 11;
    // const WAITING = 2;
    // const OTHER_COLOR = 3;
    const STAFFED = 4;
    const IN_PROCESSING = 5;
    const IN_STOCK = 6;
    const SENT_TO_CLIENT = 7;

    public static $messageCategory = 'backend';

    public static $list = [
        self::ORDERED => 'Товар заказан',
        self::RESERVE => 'Резерв',
        self::NOT_IN_STOCK => '(Отсутствует у поставщика)',           // Нет в наличии
        self::TAKE_AWAY => 'Забираем 99 %',             // (Забираем)
        self::REMOVE_RESERVE => '(Снять с резерва)',
        self::IN_PROCESSING => 'Забираем 100 %',        // В обработке ('Отложен для нас')
        // self::WAITING => 'Waiting'                   // Ожидается
        // self::OTHER_COLOR => 'Есть, но в другом цвете', // В другом цвете
        self::STAFFED => 'У курьера',                     // Укомплектовано
        self::IN_STOCK => 'На складе',
        self::SENT_TO_CLIENT => 'Отправлен клиенту',
    ];
}
