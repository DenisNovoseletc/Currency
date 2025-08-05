<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED!==true) die();

class CurrencyFilterComponent extends CBitrixComponent
{
    public function onPrepareComponentParams($arParams)
    {
        $arParams['FILTER_NAME'] = !empty($arParams['FILTER_NAME']) ? trim($arParams['FILTER_NAME']) : 'currencyFilter';
        return $arParams;
    }

    public function executeComponent()
    {
        $this->arResult['FILTER_ID'] = $this->arParams['FILTER_NAME'];
        global $APPLICATION;
        $this->arResult['ACTION_URL'] = $APPLICATION->GetCurPage();

        // Обрабатываем POST запросы с проверкой sessid (установка фильтра)
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && check_bitrix_sessid()) {
            $this->buildFilter();
            // Сохраняем фильтр в сессии
            $_SESSION[$this->arParams['FILTER_NAME']] = $GLOBALS[$this->arParams['FILTER_NAME']];
        }
        // Обрабатываем GET запросы (пагинация или восстановление фильтра)
        elseif ($_SERVER['REQUEST_METHOD'] == 'GET') {
            // Если есть сохраненный фильтр в сессии, восстанавливаем его
            if (isset($_SESSION[$this->arParams['FILTER_NAME']])) {
                $GLOBALS[$this->arParams['FILTER_NAME']] = $_SESSION[$this->arParams['FILTER_NAME']];
            } else {
                // Иначе строим фильтр из GET параметров
                $this->buildFilter();
            }
        }

        $this->includeComponentTemplate();
    }

    protected function buildFilter()
    {
        $filter = [];
        
        // Проверяем, не нажата ли кнопка сброса фильтра
        if (isset($_REQUEST['del_filter'])) {
            $GLOBALS[$this->arParams['FILTER_NAME']] = [];
            return;
        }
        
        // Получаем параметры из GET и POST запросов
        $code = $_REQUEST['find_code'] ?? '';
        $dateFrom = $_REQUEST['find_date_from'] ?? '';
        $dateTo = $_REQUEST['find_date_to'] ?? '';
        $courseFrom = $_REQUEST['find_course_from'] ?? '';
        $courseTo = $_REQUEST['find_course_to'] ?? '';

        // Отладочная информация
        error_log('Currency Filter Input - Code: "' . $code . '"');
        error_log('Currency Filter Input - Code empty: ' . (empty($code) ? 'true' : 'false'));
        error_log('Currency Filter Input - Code === "": ' . ($code === '' ? 'true' : 'false'));

        if (!empty($code) && $code !== '') {
            $filter['CODE'] = trim($code);
            error_log('Currency Filter - Adding CODE filter: ' . $code);
        } else {
            error_log('Currency Filter - No CODE filter applied');
        }
        if (!empty($dateFrom)) {
            try {
                $dateFromObj = new \Bitrix\Main\Type\DateTime($dateFrom . ' 00:00:00', 'Y-m-d H:i:s');
                $filter['>=DATE'] = $dateFromObj;
            } catch (\Exception $e) {
                error_log('Error creating DateTime for dateFrom: ' . $e->getMessage());
            }
        }
        if (!empty($dateTo)) {
            try {
                $dateToObj = new \Bitrix\Main\Type\DateTime($dateTo . ' 23:59:59', 'Y-m-d H:i:s');
                $filter['<=DATE'] = $dateToObj;
            } catch (\Exception $e) {
                error_log('Error creating DateTime for dateTo: ' . $e->getMessage());
            }
        }
        if (!empty($courseFrom)) {
            $filter['>=COURSE'] = floatval($courseFrom);
        }
        if (!empty($courseTo)) {
            $filter['<=COURSE'] = floatval($courseTo);
        }

        $GLOBALS[$this->arParams['FILTER_NAME']] = $filter;
        

    }
}
