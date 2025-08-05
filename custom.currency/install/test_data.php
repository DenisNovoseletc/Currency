<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

// Подключаем модуль
if (!CModule::IncludeModule('custom.currency')) {
    die('Модуль custom.currency не установлен');
}

use Custom\Currency\RatesTable;

echo "<h2>Проверка данных в таблице курсов валют</h2>";

// Получаем все данные из таблицы
$res = RatesTable::getList([
    'select' => ['ID', 'CODE', 'DATE', 'COURSE'],
    'order' => ['DATE' => 'DESC', 'CODE' => 'ASC']
]);

$items = $res->fetchAll();

echo "<p><strong>Всего записей в таблице: " . count($items) . "</strong></p>";

if (empty($items)) {
    echo "<p style='color: red;'>❌ Данных в таблице нет!</p>";
    echo "<p>Переустановите модуль через админку Bitrix для добавления тестовых данных.</p>";
} else {
    echo "<p style='color: green;'>✅ Данные найдены!</p>";
    
    echo "<table border='1' style='border-collapse: collapse; margin: 20px 0;'>";
    echo "<tr style='background: #f0f0f0;'>";
    echo "<th style='padding: 8px;'>ID</th>";
    echo "<th style='padding: 8px;'>Код валюты</th>";
    echo "<th style='padding: 8px;'>Дата</th>";
    echo "<th style='padding: 8px;'>Курс</th>";
    echo "</tr>";
    
    foreach ($items as $item) {
        echo "<tr>";
        echo "<td style='padding: 8px;'>" . $item['ID'] . "</td>";
        echo "<td style='padding: 8px;'>" . $item['CODE'] . "</td>";
        echo "<td style='padding: 8px;'>" . $item['DATE']->format('d.m.Y H:i') . "</td>";
        echo "<td style='padding: 8px;'>" . number_format($item['COURSE'], 2) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

echo "<hr>";
echo "<p><a href='/currency.php'>Перейти к странице курсов валют</a></p>";
echo "<p><small>Скрипт выполнен: " . date('Y-m-d H:i:s') . "</small></p>";

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_after.php");
?> 