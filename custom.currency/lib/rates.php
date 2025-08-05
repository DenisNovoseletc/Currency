<?php
namespace Custom\Currency;

use Bitrix\Main\Entity;
use Bitrix\Main\Type;

class RatesTable extends Entity\DataManager
{
    public static function getTableName()
    {
        return 'custom_currency_rates';
    }

    public static function getMap()
    {
        return array(
            new Entity\IntegerField('ID', array(
                'primary' => true,
                'autocomplete' => true,
            )),
            new Entity\StringField('CODE', array(
                'required' => true,
                'validation' => function() {
                    return array(
                        new Entity\Validator\Length(null, 3),
                    );
                },
            )),
            new Entity\DatetimeField('DATE', array(
                'required' => true,
                'default_value' => new Type\DateTime(),
            )),
            new Entity\FloatField('COURSE', array(
                'required' => true,
            )),
        );
    }
}
