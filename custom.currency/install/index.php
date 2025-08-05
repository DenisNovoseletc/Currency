<?php
use Bitrix\Main\Application;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;
use Bitrix\Main\Type\DateTime;
use Custom\Currency\RatesTable;

Loc::loadMessages(__FILE__);

class custom_currency extends CModule
{
    public function __construct()
    {
        $arModuleVersion = array();
        include(__DIR__ . '/version.php');

        $this->MODULE_ID = 'custom.currency';
        $this->MODULE_VERSION = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];
        $this->MODULE_NAME = Loc::getMessage('CUSTOM_CURRENCY_MODULE_NAME');
        $this->MODULE_DESCRIPTION = Loc::getMessage('CUSTOM_CURRENCY_MODULE_DESC');
        $this->PARTNER_NAME = Loc::getMessage('CUSTOM_CURRENCY_PARTNER_NAME');
        $this->PARTNER_URI = Loc::getMessage('CUSTOM_CURRENCY_PARTNER_URI');
    }

    public function doInstall()
    {
        try {
            ModuleManager::registerModule($this->MODULE_ID);
            $this->installDB();
            $this->installFiles();
        } catch (Exception $e) {
            error_log('Error in doInstall: ' . $e->getMessage());
            throw $e;
        }
    }

    public function doUninstall()
    {
        try {
            $this->uninstallFiles();
            $this->uninstallDB();
            ModuleManager::unRegisterModule($this->MODULE_ID);
        } catch (Exception $e) {
            error_log('Error in doUninstall: ' . $e->getMessage());
            throw $e;
        }
    }

    public function installDB()
    {
        try {
            if (Loader::includeModule($this->MODULE_ID)) {
                try {
                    RatesTable::getEntity()->createDbTable();
                    $this->installTestData();
                } catch (Exception $e) {
                    error_log('Error creating table: ' . $e->getMessage());
                    throw $e; // Перебрасываем ошибку дальше
                }
            } else {
                throw new Exception('Module ' . $this->MODULE_ID . ' could not be loaded');
            }
        } catch (Exception $e) {
            error_log('Error in installDB: ' . $e->getMessage());
            throw $e;
        }
    }

    public function uninstallDB()
    {
        try {
            $connection = Application::getConnection();
            $tableName = 'custom_currency_rates';
            
            // Пытаемся удалить таблицу, игнорируя ошибки если таблица не существует
            try {
                $connection->dropTable($tableName);
            } catch (Exception $e) {
                // Если таблица не существует, это нормально - просто логируем
                error_log('Table ' . $tableName . ' does not exist or already dropped: ' . $e->getMessage());
            }
        } catch (Exception $e) {
            error_log('Error in uninstallDB: ' . $e->getMessage());
        }
    }

    public function installFiles()
    {
        try {
            // Копируем компоненты
            CopyDirFiles(
                $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/' . $this->MODULE_ID . '/install/components',
                $_SERVER['DOCUMENT_ROOT'] . '/bitrix/components',
                true,
                true
            );
            
            // Копируем файлы админки
            CopyDirFiles(
                $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/' . $this->MODULE_ID . '/admin',
                $_SERVER['DOCUMENT_ROOT'] . '/bitrix/admin',
                true,
                true
            );
            
            // Копируем файл currency.php в корень сайта
            if (file_exists($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/' . $this->MODULE_ID . '/install/currency.php')) {
                copy(
                    $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/' . $this->MODULE_ID . '/install/currency.php',
                    $_SERVER['DOCUMENT_ROOT'] . '/currency.php'
                );
            }
            
            // Копируем дополнительные файлы в корень сайта
            $additionalFiles = [
                'test_data.php',
                'clear_cache.php',
                'README.md'
            ];
            
            foreach ($additionalFiles as $file) {
                if (file_exists($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/' . $this->MODULE_ID . '/install/' . $file)) {
                    copy(
                        $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/' . $this->MODULE_ID . '/install/' . $file,
                        $_SERVER['DOCUMENT_ROOT'] . '/' . $file
                    );
                }
            }
            
            return true;
        } catch (Exception $e) {
            error_log('Error in installFiles: ' . $e->getMessage());
            throw $e;
        }
    }

    public function uninstallFiles()
    {
        try {
            // Удаляем компоненты
            DeleteDirFiles(
                $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/' . $this->MODULE_ID . '/install/components/custom',
                $_SERVER['DOCUMENT_ROOT'] . '/bitrix/components/custom'
            );
            
            // Удаляем файлы админки
            $adminFiles = [
                'custom_currency_admin.php',
                '.menu.php'
            ];
            
            foreach ($adminFiles as $file) {
                if (file_exists($_SERVER['DOCUMENT_ROOT'] . '/bitrix/admin/' . $file)) {
                    unlink($_SERVER['DOCUMENT_ROOT'] . '/bitrix/admin/' . $file);
                }
            }
            
            // Удаляем дополнительные файлы из корня сайта
            $additionalFiles = [
                'currency.php',
                'test_data.php',
                'clear_cache.php',
                'README.md'
            ];
            
            foreach ($additionalFiles as $file) {
                if (file_exists($_SERVER['DOCUMENT_ROOT'] . '/' . $file)) {
                    unlink($_SERVER['DOCUMENT_ROOT'] . '/' . $file);
                }
            }
            
            return true;
        } catch (Exception $e) {
            error_log('Error in uninstallFiles: ' . $e->getMessage());
            throw $e;
        }
    }

    protected function installTestData()
    {
        try {
            // Тестовые данные из вашего файла add_test_data.php
            $testData = [
                ['CODE' => 'USD', 'DATE' => new DateTime('01.01.2024 00:00:00'), 'COURSE' => 75.50],
                ['CODE' => 'USD', 'DATE' => new DateTime('02.01.2024 00:00:00'), 'COURSE' => 75.80],
                ['CODE' => 'USD', 'DATE' => new DateTime('03.01.2024 00:00:00'), 'COURSE' => 76.20],
                ['CODE' => 'USD', 'DATE' => new DateTime('04.01.2024 00:00:00'), 'COURSE' => 75.90],
                ['CODE' => 'USD', 'DATE' => new DateTime('05.01.2024 00:00:00'), 'COURSE' => 76.50],
                ['CODE' => 'USD', 'DATE' => new DateTime('06.01.2024 00:00:00'), 'COURSE' => 76.80],
                ['CODE' => 'USD', 'DATE' => new DateTime('07.01.2024 00:00:00'), 'COURSE' => 77.10],
                ['CODE' => 'USD', 'DATE' => new DateTime('08.01.2024 00:00:00'), 'COURSE' => 77.30],
                
                ['CODE' => 'EUR', 'DATE' => new DateTime('01.01.2024 00:00:00'), 'COURSE' => 82.30],
                ['CODE' => 'EUR', 'DATE' => new DateTime('02.01.2024 00:00:00'), 'COURSE' => 82.60],
                ['CODE' => 'EUR', 'DATE' => new DateTime('03.01.2024 00:00:00'), 'COURSE' => 83.10],
                ['CODE' => 'EUR', 'DATE' => new DateTime('04.01.2024 00:00:00'), 'COURSE' => 82.80],
                ['CODE' => 'EUR', 'DATE' => new DateTime('05.01.2024 00:00:00'), 'COURSE' => 83.40],
                ['CODE' => 'EUR', 'DATE' => new DateTime('06.01.2024 00:00:00'), 'COURSE' => 83.70],
                ['CODE' => 'EUR', 'DATE' => new DateTime('07.01.2024 00:00:00'), 'COURSE' => 84.00],
                ['CODE' => 'EUR', 'DATE' => new DateTime('08.01.2024 00:00:00'), 'COURSE' => 84.20],
                
                ['CODE' => 'GBP', 'DATE' => new DateTime('01.01.2024 00:00:00'), 'COURSE' => 95.20],
                ['CODE' => 'GBP', 'DATE' => new DateTime('02.01.2024 00:00:00'), 'COURSE' => 95.50],
                ['CODE' => 'GBP', 'DATE' => new DateTime('03.01.2024 00:00:00'), 'COURSE' => 96.10],
                ['CODE' => 'GBP', 'DATE' => new DateTime('04.01.2024 00:00:00'), 'COURSE' => 95.80],
                ['CODE' => 'GBP', 'DATE' => new DateTime('05.01.2024 00:00:00'), 'COURSE' => 96.30],
                ['CODE' => 'GBP', 'DATE' => new DateTime('06.01.2024 00:00:00'), 'COURSE' => 96.60],
                ['CODE' => 'GBP', 'DATE' => new DateTime('07.01.2024 00:00:00'), 'COURSE' => 97.00],
                ['CODE' => 'GBP', 'DATE' => new DateTime('08.01.2024 00:00:00'), 'COURSE' => 97.20],
                
                ['CODE' => 'CNY', 'DATE' => new DateTime('01.01.2024 00:00:00'), 'COURSE' => 10.50],
                ['CODE' => 'CNY', 'DATE' => new DateTime('02.01.2024 00:00:00'), 'COURSE' => 10.60],
                ['CODE' => 'CNY', 'DATE' => new DateTime('03.01.2024 00:00:00'), 'COURSE' => 10.70],
                ['CODE' => 'CNY', 'DATE' => new DateTime('04.01.2024 00:00:00'), 'COURSE' => 10.65],
                ['CODE' => 'CNY', 'DATE' => new DateTime('05.01.2024 00:00:00'), 'COURSE' => 10.75],
                ['CODE' => 'CNY', 'DATE' => new DateTime('06.01.2024 00:00:00'), 'COURSE' => 10.80],
                ['CODE' => 'CNY', 'DATE' => new DateTime('07.01.2024 00:00:00'), 'COURSE' => 10.85],
                ['CODE' => 'CNY', 'DATE' => new DateTime('08.01.2024 00:00:00'), 'COURSE' => 10.90],
                
                ['CODE' => 'JPY', 'DATE' => new DateTime('01.01.2024 00:00:00'), 'COURSE' => 0.52],
                ['CODE' => 'JPY', 'DATE' => new DateTime('02.01.2024 00:00:00'), 'COURSE' => 0.53],
                ['CODE' => 'JPY', 'DATE' => new DateTime('03.01.2024 00:00:00'), 'COURSE' => 0.54],
                ['CODE' => 'JPY', 'DATE' => new DateTime('04.01.2024 00:00:00'), 'COURSE' => 0.53],
                ['CODE' => 'JPY', 'DATE' => new DateTime('05.01.2024 00:00:00'), 'COURSE' => 0.55],
                ['CODE' => 'JPY', 'DATE' => new DateTime('06.01.2024 00:00:00'), 'COURSE' => 0.56],
                ['CODE' => 'JPY', 'DATE' => new DateTime('07.01.2024 00:00:00'), 'COURSE' => 0.57],
                ['CODE' => 'JPY', 'DATE' => new DateTime('08.01.2024 00:00:00'), 'COURSE' => 0.58],
            ];

            // Добавляем тестовые данные
            foreach ($testData as $data) {
                try {
                    $result = RatesTable::add($data);
                    if (!$result->isSuccess()) {
                        error_log('Error adding test data: ' . implode(', ', $result->getErrorMessages()));
                    }
                } catch (Exception $e) {
                    error_log('Exception adding test data: ' . $e->getMessage());
                }
            }
        } catch (Exception $e) {
            error_log('Error in installTestData: ' . $e->getMessage());
            throw $e;
        }
    }
}