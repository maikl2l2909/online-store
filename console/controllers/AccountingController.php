<?php

namespace console\controllers;

use common\enums\PaymentMethod;
use yii\console\Controller;
use yii\helpers\Console;
use common\models\{Accounting, OrderProduct, Delivery};
use common\enums\{InvoiceStatus, DeliveryMethod, RecordStatus};

class AccountingController extends Controller
{
    /*public function actionFillOrderProductId()
    {
        $start = microtime(true);
        
        $accountings = Accounting::find()->all();
        
        foreach ($accountings as $accounting) {
            $orderProduct = OrderProduct::findOne([
                'order_id' => $accounting->order_id,
                'product_id' => $accounting->product_id,
            ]);
            
            $accounting->updateAttributes([
                'order_product_id' => $orderProduct->id,
            ]);
        }
        
        Console::output('Время заполнения поля {{%accounting}}.order_product_id: ' . round(microtime(true) - $start, 2) . ' сек');
    }*/
    
    /*public function actionFillStatusInvoice()
    {
        $start = microtime(true);
        
        $accountings = Accounting::findAll([
            'status_invoice' => null,
        ]);
        
        foreach ($accountings as $accounting) {
            $accounting->updateAttributes([
                'status_invoice' => InvoiceStatus::WITHOUT_DOCUMENT,
            ]);
        }
        
        Console::output('Время заполнения поля {{%accounting}}.status_invoice: ' . round(microtime(true) - $start, 2) . ' сек');
    }*/
    
    /*public function actionUpdateDeliveryMethod()
    {
        $start = microtime(true);
        
        $accountings = Accounting::find()->all();
        
        foreach ($accountings as $accounting) {
            $accounting->updateAttributes([
                'delivery_method' => ($accounting->order->delivery_id == Delivery::RU_POSTAL_TRANSFER)
                    ? DeliveryMethod::UNOFFICIAL // Простая почтовая пересылка (РФ) = неофициальные отправки в учёте
                    : DeliveryMethod::OFFICIAL,  // все остальные = официальные отправки в учёте
            ]);
        }
        
        Console::output('Время обновления {{%accounting}}.delivery_method: ' . round(microtime(true) - $start, 2) . ' сек');
    }*/
    
    /*public function actionFillStatusRecord()
    {
        $start = microtime(true);
        
        $accountings = Accounting::find()
            ->where(['status_record' => NULL])
            ->all()
        ;
        
        foreach ($accountings as $accounting) {
            $accounting->updateAttributes([
                'status_record' => RecordStatus::NOT_PAID,
            ]);
        }
        
        Console::output('Время заполнения {{%accounting}}.status_record: ' . round(microtime(true) - $start, 2) . ' сек');
    }*/
    
    /*public function actionAddDataFromCsvFile()
    {
        $start = microtime(true);
        
        $transaction = \Yii::$app->db->beginTransaction();
        
        try {
            $filename = __DIR__ . '/../../UNIQUE_accounting.csv';
            $csv = \console\helpers\CsvParser::parseWithHeaders($filename);
            $csvWithProductInfo = \console\helpers\accounting\DataImport::addProductinfo($csv);

            foreach ($csvWithProductInfo as $data) {
                $accounting = new \console\helpers\accounting\Accounting;
                $accounting->load($data, '');

                if (!$accounting->save()) {
                    $message = 'Новая запись с характеристиками order_id = %d, product_id = %d, '
                        . 'order_product_id = %d не добавлена (проверьте правила валидации).';

                    throw new \RuntimeException( 
                        sprintf($message, $accounting->order_id, $accounting->product_id, $accounting->order_product_id)
                    );
                }
            }
            
            $transaction->commit();
        } catch (\Throwable $e) {
            $transaction->rollBack();
            
            throw $e;
        }
        
        Console::output('Время парсинга CSV-файла и добавление данных в {{%accounting}}: ' . round(microtime(true) - $start, 2) . ' сек');
    }*/

    /*public function actionFillPayedAt()
    {
        $start = microtime(true);

        $accountings = Accounting::find()
            ->where(['payment_method' => PaymentMethod::CASH_PAYMENT])
            ->all()
        ;

        foreach ($accountings as $accounting) {
            $accounting->updateAttributes([
                'payed_at' => $accounting->created_at,
            ]);
        }

        Console::output('Время заполнения {{%accounting}}.payed_at: ' . round(microtime(true) - $start, 2) . ' сек');
    }*/
    
    /*public function actionFillPayedAt()
    {
        $start = microtime(true);
        
        $accountings = Accounting::findAll([
            'payment_method' => PaymentMethod::CASH_PAYMENT,
            'status_record' => RecordStatus::NOT_PAID,
            'payed_at' => null,
        ]);
        
        foreach ($accountings as $accounting) {
            $accounting->updateAttributes([
                'payed_at' => $accounting->created_at,
            ]);
        }
        
        Console::output('Время заполнения {{%accounting}}.payed_at: ' . round(microtime(true) - $start, 2) . ' сек');
    }*/
}
