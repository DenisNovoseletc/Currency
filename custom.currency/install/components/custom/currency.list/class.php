<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED!==true) die();

use Bitrix\Main\Loader;
use Bitrix\Main\UI\PageNavigation;
use Custom\Currency\RatesTable;

class CurrencyListComponent extends CBitrixComponent
{
    public function onPrepareComponentParams($arParams)
    {
        $arParams['CACHE_TIME'] = isset($arParams['CACHE_TIME']) ? $arParams['CACHE_TIME'] : 36000000;
        $arParams['FILTER_NAME'] = !empty($arParams['FILTER_NAME']) ? trim($arParams['FILTER_NAME']) : 'currencyFilter';
        $arParams['DISPLAY_FIELDS'] = !empty($arParams['DISPLAY_FIELDS']) ? $arParams['DISPLAY_FIELDS'] : ['CODE', 'DATE', 'COURSE'];
        $arParams['PAGER_TEMPLATE'] = !empty($arParams['PAGER_TEMPLATE']) ? trim($arParams['PAGER_TEMPLATE']) : '.default';
        $arParams['DISPLAY_TOP_PAGER'] = $arParams['DISPLAY_TOP_PAGER'] == 'Y';
        $arParams['DISPLAY_BOTTOM_PAGER'] = $arParams['DISPLAY_BOTTOM_PAGER'] != 'N';

        return $arParams;
    }

    public function executeComponent()
    {
        if (!Loader::includeModule('custom.currency')) {
            ShowError('Module custom.currency not installed');
            return;
        }

        // Временно отключаем кеширование для отладки
        $this->arResult = $this->getList();
        $this->includeComponentTemplate();

        if ($this->arParams['SET_TITLE'] == 'Y') {
            global $APPLICATION;
            $APPLICATION->SetTitle('Курсы валют');
        }
    }

    protected function getList()
    {
        $result = [];
        $filter = $this->getFilter();
        $select = $this->getSelect();

        $nav = new PageNavigation('nav-currency');
        $nav->allowAllRecords(true)
            ->setPageSize(1000) // Показываем все записи
            ->initFromUri();

        $res = RatesTable::getList([
            'select' => $select,
            'filter' => $filter,
            'count_total' => true,
            'offset' => $nav->getOffset(),
            'limit' => $nav->getLimit(),
        ]);

        $result['ITEMS'] = $res->fetchAll();
        $nav->setRecordCount($res->getCount());

        $result['NAV_OBJECT'] = $nav;
        
        // Добавляем количество записей для отображения
        $result['TOTAL_COUNT'] = $res->getCount(); // Общее количество записей
        $result['SHOWN_COUNT'] = count($result['ITEMS']); // Показано записей
        $result['HAS_MORE'] = false; // Не показываем кнопку "Показать еще"
        


        return $result;
    }

    protected function getFilter()
    {
        $filter = [];
        if (!empty($GLOBALS[$this->arParams['FILTER_NAME']])) {
            $filter = $GLOBALS[$this->arParams['FILTER_NAME']];
        }
        

        
        return $filter;
    }

    protected function getSelect()
    {
        $select = ['ID'];
        foreach ($this->arParams['DISPLAY_FIELDS'] as $field) {
            if (!in_array($field, $select)) {
                $select[] = $field;
            }
        }
        return $select;
    }
}
