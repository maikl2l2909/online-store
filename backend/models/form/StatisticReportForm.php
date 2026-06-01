<?php

namespace backend\models\form;

class StatisticReportForm extends \yii\base\Model
{
    public
       $groupBy,
       $startDate,
       $endDate
    ;
    
    public function formName()
    {
        return '';
    }
    
    public function rules()
    {
        return [
            [['groupBy'], 'default', 'value' => 'day'],
            [['groupBy'], 'required', 'message' => 'Выберите режим группировки'],
            [['groupBy'], 'match', 'pattern' => '~(day|week|month)~', 'message' => 'Режим группировки можеть быть day, week или month'],
            [['startDate'], 'default', 'value' => (new \DateTime)->modify('-1 month')->format('Y-m-d')],
            [['startDate'], 'required', 'message' => 'Укажите дату начала периода'],
            [['endDate'], 'default', 'value' => (new \DateTime)->format('Y-m-d')],
            [['endDate'], 'required', 'message' => 'Укажите дату окончания периода'],
            [['startDate', 'endDate'], 'date', 'format' => 'php:Y-m-d', 'message' => 'Дата должна быть в формате Y-m-d'],
        ];
    }
    
    public function fetch($queryParams)
    {
        $this->load($queryParams);
        
        if (!$this->validate()) {
            foreach ($this->getFirstErrors() as $errorMessage) {
                throw new \backend\models\form\StatisticReportFormException($errorMessage);
            }
        }
        
        return $this;
    }
}
