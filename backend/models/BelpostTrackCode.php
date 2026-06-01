<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 17.09.2018
 * Time: 16:49
 */

namespace backend\models;

use backend\interfaces\iTrackCodeSystem;
use common\models\Delivery;
use common\models\Order;
use common\models\OrderStatus;
use GuzzleHttp\Client;
use DiDom\Document;

class BelpostTrackCode implements iTrackCodeSystem
{
    public static function getSentOrders()
    {
        $orderStatuses = [];

        $ordersBatch = Order::find()
            ->andWhere(['order_status_id' => OrderStatus::SENT])
            ->andWhere(['delivery_id' => Delivery::BY_POSTAL_TRANSFER])
            ->andWhere(['not', ['track_code' => null]])
            ->andWhere(['regexp', 'track_code', '^PC[0-9A-Z]*BY$'])
            ->batch(20 );

        $client = new Client();
        $document = new Document();

        foreach ($ordersBatch as $orders) {
            foreach ($orders as $order) {
                $res = $client->post('https://webservices.belpost.by/searchRu/' . $order->track_code)->getBody();
                $document->loadHtml($res->getContents());
                $tableStatus = $document->find("//table[contains(@id, 'GridInfo0')]", \DiDom\Query::TYPE_XPATH);

                $eventsOrder = [];

                if (isset($tableStatus[0])) {
                    $eventList = $tableStatus[0]->toDocument()->find('tr');
                } else { continue; }

                unset($eventList[0]);
                foreach ($eventList as $item) {
                    preg_match("/\d{2}\.\d{2}\.\d{4}/", $item->text(), $matches);
                    $eventsOrder [] = [
                        'date' => $matches[0],
                        'status' => trim(preg_replace("/\d{2}\.\d{2}\.\d{4}/", ' ', preg_replace('/\s+/', ' ', $item->text())))
                    ];
                }

                $lastStatus = array_pop($eventsOrder)['status'];

                if (strpos($lastStatus, 'Отправление подготовлено к вручению/попытка доставки')) {
                    $orderStatuses += [$order->id => OrderStatus::DELIVERED_TO_THE_CLIENT];
                } elseif (strpos($lastStatus, 'Вручено')) {
                    $orderStatuses += [$order->id => OrderStatus::RECEIVED_BY_THE_CLIENT];
                } else {
                    $position = null;
                    foreach ($eventsOrder as $key => $event) {
                        if (strpos($event['status'], 'Отправление подготовлено к вручению/попытка доставки')) {
                            $position = $key;
                            break;
                        }
                    }

                    if ($position && !strpos($eventsOrder[$position+1]['status'], 'Вручено')) {
                        $orderStatuses += [$order->id => OrderStatus::SENTED_TO_US];
                    }
                }
            }
        }

        return $orderStatuses;
    }

    public static function getDeliveredOrders()
    {
        $orderStatuses = [];

        $ordersBatch = Order::find()
            ->andWhere(['order_status_id' => OrderStatus::DELIVERED_TO_THE_CLIENT])
            ->andWhere(['delivery_id' => Delivery::BY_POSTAL_TRANSFER])
            ->andWhere(['not', ['track_code' => null]])
            ->andWhere(['regexp', 'track_code', '^PC[0-9A-Z]*BY$'])
            ->batch(20 );

        $client = new Client();
        $document = new Document();
        foreach ($ordersBatch as $orders) {
            foreach ($orders as $order) {
                $res = $client->post('https://webservices.belpost.by/searchRu/' . $order->track_code)->getBody();
                $document->loadHtml($res->getContents());
                $tableStatus = $document->find("//table[contains(@id, 'GridInfo0')]", \DiDom\Query::TYPE_XPATH);

                $eventsOrder = [];
                $eventList = $tableStatus[0]->toDocument()->find('tr');
                unset($eventList[0]);
                foreach ($eventList as $item) {
                    preg_match("/\d{2}\.\d{2}\.\d{4}/", $item->text(), $matches);
                    $eventsOrder [] = [
                        'date' => $matches[0],
                        'status' => trim(preg_replace("/\d{2}\.\d{2}\.\d{4}/", ' ', preg_replace('/\s+/', ' ', $item->text())))
                    ];
                }

                $lastStatus = array_pop($eventsOrder)['status'];

                if (strpos($lastStatus, 'Вручено')) {
                    $orderStatuses += [$order->id => OrderStatus::RECEIVED_BY_THE_CLIENT];
                } else {
                    $position = null;
                    foreach ($eventsOrder as $key => $event) {
                        if (strpos($event['status'], 'Отправление подготовлено к вручению/попытка доставки')) {
                            $position = $key;
                            break;
                        }
                    }

                    if ($position && !strpos($eventsOrder[$position + 1]['status'], 'Вручено')) {
                        $orderStatuses += [$order->id => OrderStatus::SENTED_TO_US];
                    }
                }
            }
        }

        return $orderStatuses;
    }
}