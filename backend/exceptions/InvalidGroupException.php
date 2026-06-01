<?php

namespace backend\exceptions;

class InvalidGroupException extends \Exception
{
    protected $message = 'Неверный тип группировки. Допустимые значения: day, week и month.';
}
