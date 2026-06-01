<?php

namespace common\components\direct;

use Biplane\YandexDirect\User;
use Biplane\YandexDirect\Api\V5\Reports;

class Report extends Reports
{
    /**
     * @var bool $includeVat
     * @var bool $includeDiscount
     * @var float|null $customVat
     * @var string $accountCurrency
     */
    public
        $includeVat,
        $includeDiscount,
        $customVat,
        $accountCurrency;
    
    /**
     * @param User $user
     * @param bool $includeVat
     * @param bool $includeDiscount
     * @param float|null $customVat
     * @param string $accountCurrency
     */
    public function __construct(
        User $user,
        $includeVat,
        $includeDiscount,
        $customVat,
        $accountCurrency
    ) {
        $this->includeVat = $includeVat;
        $this->includeDiscount = $includeDiscount;
        $this->customVat = $customVat;
        $this->accountCurrency = $accountCurrency;
        
        parent::__construct($user);
    }
}
