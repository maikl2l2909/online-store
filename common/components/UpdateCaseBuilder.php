<?php

namespace common\components;

class UpdateCaseBuilder
{
    /**
     * @var array $tree
     * @var string $sql
     */
    public $tree,
           $sql;
    
    /**
     * Принимает массив со структурой:
     * 
     * [
     *     'advert_statistic' => [
     *         [
     *             'updateColumn' => 'yandex_direct_clicks',
     *             'caseColumn' => 'date',
     *             'rules' => [
     *                 ['2017-09-01', 0.01],
     *                 ['2017-09-02', 0.02],
     *             ],
     *             'default' => 0.00,
     *         ],
     *         [
     *             'updateColumn' => 'yandex_direct_cost',
     *             'caseColumn' => 'date',
     *             'rules' => [
     *                 ['2017-09-01', 1],
     *                 ['2017-09-02', 2],
     *             ],
     *             'default' => 0,
     *         ],
     *     ],
     * ];
     * 
     * @param array $tree
     * 
     * @return void
     */
    public function __construct(array $tree)
    {
        $this->tree = $tree;
        
        $this->init();
    }
    
    /**
     * @return void
     */
    public function init()
    {
        $tablename = array_keys($this->tree)[0];

        $this->sql .= "UPDATE {{%{$tablename}}}" . PHP_EOL;
        $this->sql .= "SET" . PHP_EOL;

        foreach ($this->tree as $columns) {
            foreach ($columns as $index => $column) {
                extract($column);

                $this->sql .= "[[{$updateColumn}]] = CASE [[{$caseColumn}]]" . PHP_EOL;

                foreach ($rules as $rule) {
                    list($when, $then) = $rule;
                    $this->sql .= "\t" . "WHEN '{$when}' THEN {$then}" . PHP_EOL;
                }

                $this->sql .= "\t" . "ELSE {$default}" . PHP_EOL;
                $this->sql .= (count($columns) != $index + 1) ? "END," . PHP_EOL : "END;";
            }
        }
    }
    
    /**
     * Вернёт UPDATE в виде:
     * 
     * UPDATE {{%advert_statistic}}
     * SET
     * [[yandex_direct_clicks]] = CASE [[date]]
     *     WHEN '2017-09-01' THEN 0.01
     *     WHEN '2017-09-02' THEN 0.02
     *     ELSE 0.00
     * END,
     * [[yandex_direct_cost]] = CASE [[date]]
     *     WHEN '2017-09-01' THEN 1
     *     WHEN '2017-09-02' THEN 2
     *     ELSE 0
     * END;
     * 
     * @return string
     */
    public function __toString()
    {
        return $this->sql;
    }
}
