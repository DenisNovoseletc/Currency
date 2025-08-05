<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

$APPLICATION->SetTitle("Курсы валют");
$APPLICATION->SetPageProperty("title", "Курсы валют - Система управления курсами валют");

// Подключаем стили
$APPLICATION->SetAdditionalCSS("/bitrix/css/main/font-awesome/css/font-awesome.min.css");
?>

<?php $APPLICATION->IncludeComponent("bitrix:main.include", "", Array(
    "AREA_FILE_SHOW" => "page",
    "AREA_FILE_SUFFIX" => "top",
    "EDIT_TEMPLATE" => ""
)); ?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1 class="page-title">Курсы валют</h1>
            <p class="page-description">Система управления и отображения курсов валют</p>
        </div>
    </div>

    <!-- Фильтр курсов валют -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Фильтр курсов валют</h3>
                </div>
                <div class="card-body">
                    <?php $APPLICATION->IncludeComponent(
                        "custom:currency.filter",
                        "",
                        Array(
                            "FILTER_NAME" => "currencyFilter",
                            "CACHE_TYPE" => "A",
                            "CACHE_TIME" => "3600"
                        )
                    ); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Список курсов валют -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Список курсов валют</h3>
                </div>
                <div class="card-body">
                    <?php $APPLICATION->IncludeComponent(
                        "custom:currency.list",
                        "",
                        Array(
                            "FILTER_NAME" => "currencyFilter",
                            "CACHE_TYPE" => "A",
                            "CACHE_TIME" => "3600",
                            "ELEMENTS_PER_PAGE" => "20",
                            "SORT_FIELD" => "DATE",
                            "SORT_ORDER" => "DESC"
                        )
                    ); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.page-title {
    color: #333;
    margin-bottom: 10px;
    font-size: 2.5em;
    font-weight: 300;
}

.page-description {
    color: #666;
    margin-bottom: 30px;
    font-size: 1.1em;
}

.card {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 8px;
    margin-bottom: 30px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.card-header {
    background: #f8f9fa;
    border-bottom: 1px solid #ddd;
    padding: 15px 20px;
    border-radius: 8px 8px 0 0;
}

.card-header h3 {
    margin: 0;
    color: #333;
    font-size: 1.2em;
    font-weight: 500;
}

.card-body {
    padding: 20px;
}

.row {
    margin: 0 -15px;
}

.col-md-12 {
    padding: 0 15px;
}

@media (max-width: 768px) {
    .container {
        padding: 10px;
    }
    
    .page-title {
        font-size: 2em;
    }
    
    .card-body {
        padding: 15px;
    }
}
</style>

<?php require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_after.php"); ?> 