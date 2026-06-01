<?php

namespace backend\grid;

use kartik\grid\DataColumn;
use yii\helpers\Html;
use Spatie\Url\Url;

class SuperiorDataColumn extends DataColumn
{
    /**
     * @inheritdoc
     */
    public function renderHeaderCell()
    {
        $headerCellContent = $this->renderHeaderCellContent();
        
        if ($this->attribute !== null
            && $this->enableSorting
            && ($sort = $this->grid->dataProvider->getSort()) !== false
            && $sort->hasAttribute($this->attribute)
        ) {
            $createdUrl = $sort->createUrl($this->attribute);
            
            $onlyEmptyFieldName = sprintf('%s_only_empty', $this->attribute);
            $notEmptyFieldName = sprintf('%s_not_empty', $this->attribute);
            
            $url = Url::fromString($createdUrl)->withoutQueryParameter('sort');
            
            $urlWithQuery = clone $url;
            
            $urlWithoutQuery = $url
                ->withoutQueryParameter($onlyEmptyFieldName)
                ->withoutQueryParameter($notEmptyFieldName)
            ;
            
            $onlyEmptyUrl = $urlWithoutQuery->withQueryParameter($onlyEmptyFieldName, true);
            $notEmptyUrl = $urlWithoutQuery->withQueryParameter($notEmptyFieldName, true);
            
            if ($urlWithQuery->hasQueryParameter($onlyEmptyFieldName)) {
                $onlyEmptyUrl = $urlWithoutQuery->withoutQueryParameter($onlyEmptyFieldName);
            }
            
            if ($urlWithQuery->hasQueryParameter($notEmptyFieldName)) {
                $notEmptyUrl = $urlWithoutQuery->withoutQueryParameter($notEmptyFieldName);
            }
            
            $defaultButtonCssClass = 'btn btn-default btn-xs';
            $activeButtonCssClass = 'btn btn-default btn-xs active';
            
            $headerCellContent .= '<div class="btn-group">';
            
            $headerCellContent .= Html::a('<i class="fa fa-file-o"></i>', $onlyEmptyUrl, [
                'class' => $urlWithQuery->hasQueryParameter($onlyEmptyFieldName) ? $activeButtonCssClass : $defaultButtonCssClass,
                'data-toggle' => 'tooltip',
                'title' => 'Показать пустые',
            ]);

            $headerCellContent .= Html::a('<i class="fa fa-file-text-o"></i>', $notEmptyUrl, [
                'class' => $urlWithQuery->hasQueryParameter($notEmptyFieldName) ? $activeButtonCssClass : $defaultButtonCssClass,
                'data-toggle' => 'tooltip',
                'title' => 'Показать заполненные',
            ]);
            
            $headerCellContent .= '</div>';
        }
        
        return Html::tag('th', $headerCellContent, $this->headerOptions);
    }
}
