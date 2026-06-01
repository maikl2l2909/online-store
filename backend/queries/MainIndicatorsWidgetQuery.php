<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 17.04.2019
 * Time: 11:52
 */

namespace backend\queries;


class MainIndicatorsWidgetQuery
{
    /**
     * @var $startDate DateTime Дата начала периода
     * @var $endDate DateTime Дата окончания периода
     */
    public $startDate,
        $endDate
    ;

    /**
     * Внедряем зависимости через конструктов
     *
     * @param DateTime $startDate
     * @param DateTime $endDate
     *
     * @return void
     */
    public function __construct(DateTime $startDate, DateTime $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function getValues()
    {

    }
}