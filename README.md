📋 Что происходит при установке:
✅ Создается таблица custom_currency_rates
✅ Добавляются тестовые данные (40 записей)
✅ Копируются компоненты в /bitrix/components/custom/
✅ Создается страница currency.php в корне сайта
✅ Копируются полезные файлы:
test_data.php - для проверки данных
clear_cache.php - для очистки кеша
README.md - документация
🎯 Краткая инструкция для пользователя:
Установка: http://localhost/bitrix/admin/module_admin.php → найти "Курсы валют" → "Установить"
http://localhost/bitrix/admin/  → Marketplace → Установленные решения→ Курсы валют (Кастомный модуль) (custom.currency)
Модуль для работы с курсами валют.
Доступ: http://localhost/currency.php
Проверка данных: http://localhost/test_data.php
Очистка кеша: http://localhost/clear_cache.php
custom.currency/
├── install/
│   ├── index.php (181 строка) - основной файл установки
│   ├── version.php (6 строк) - версия модуля
│   ├── currency.php (142 строки) - готовая страница курсов валют
│   ├── test_data.php (53 строки) - проверка данных в таблице
│   ├── clear_cache.php (27 строк) - очистка кеша Bitrix
│   ├── README.md (63 строки) - краткая документация
│   └── components/
│       └── custom/
│           ├── currency.list/ (компонент списка валют)
│           └── currency.filter/ (компонент фильтра)
├── lib/
│   └── rates.php (39 строк) - класс таблицы валютных курсов
├── lang/
│   └── ru/ (локализация)
├── admin/ (пустая папка)
└── include.php (9 строк) - автозагрузка классов
