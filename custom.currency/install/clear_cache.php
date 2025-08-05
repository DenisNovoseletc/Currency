<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

echo "<h2>Очистка кеша Bitrix</h2>";

// Очищаем кеш компонентов
BXClearCache(true, "/bitrix/cache/");
echo "<p style='color: green;'>✅ Кеш компонентов очищен</p>";

// Очищаем кеш модулей
BXClearCache(true, "/bitrix/cache/");
echo "<p style='color: green;'>✅ Кеш модулей очищен</p>";

// Очищаем кеш меню
BXClearCache(true, "/bitrix/cache/");
echo "<p style='color: green;'>✅ Кеш меню очищен</p>";

// Очищаем кеш страниц
BXClearCache(true, "/bitrix/cache/");
echo "<p style='color: green;'>✅ Кеш страниц очищен</p>";

echo "<hr>";
echo "<p><a href='/currency.php'>Перейти к странице курсов валют</a></p>";
echo "<p><small>Скрипт выполнен: " . date('Y-m-d H:i:s') . "</small></p>";

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_after.php");
?> 