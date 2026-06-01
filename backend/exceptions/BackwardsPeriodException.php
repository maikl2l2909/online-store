<?php

namespace backend\exceptions;

class BackwardsPeriodException extends \Exception
{
    protected $message = 'Дата начала периода не должна быть больше даты окончания периода.';
}
