<?php

namespace App\Models\Lists;

use Bitrix\Iblock\ElementPropertyTable;
use Bitrix\Main\DB\SqlExpression;
use Bitrix\Main\Entity\ReferenceField;
use App\Models\AbstractIblockPropertyValuesTable;

class DoctorsPropertyValuesTable extends AbstractIblockPropertyValuesTable
{
    const IBLOCK_ID = 17;

    public static function getMap(): array
    {
        $map = [
            'MED_SERVICES_LINK' => new ReferenceField(
                'MED_SERVICES_LINK',
                ElementPropertyTable::class,
                [
                    '=this.IBLOCK_ELEMENT_ID' => 'ref.IBLOCK_ELEMENT_ID',
                    '=ref.IBLOCK_PROPERTY_ID' => new SqlExpression('?i', static::getPropertyId('MED_SERVICES'))
                ]
            ),
            'MED_SERVICE_ELEMENT' => new ReferenceField(
                'MED_SERVICE_ELEMENT',
                MedservicesPropertyValuesTable::class,
                ['=this.MED_SERVICES_LINK.VALUE' => 'ref.IBLOCK_ELEMENT_ID']
            ),
        ];

        return parent::getMap() + $map;
    }
}