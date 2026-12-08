<?php

use App\Models\Lists\DoctorsPropertyValuesTable;
use App\Models\Lists\MedservicesPropertyValuesTable;
use Bitrix\Main\Entity\ExpressionField;

$propId = DoctorsPropertyValuesTable::getPropertyId('MED_SERVICES');

$doctor = DoctorsPropertyValuesTable::query()
    ->addSelect('ELEMENT.NAME') 
    ->addSelect('LAST_NAME')
    ->addSelect('FIRST_NAME')
    ->addSelect('MIDDLE_NAME')
    ->addSelect('IBLOCK_ELEMENT_ID') 
    ->registerRuntimeField(
        'MED_SERVICES_IDS',
        new ExpressionField(
            'MED_SERVICES_IDS',
            '(SELECT GROUP_CONCAT(VALUE SEPARATOR ",") FROM b_iblock_element_prop_m17 WHERE IBLOCK_ELEMENT_ID = %s AND IBLOCK_PROPERTY_ID = ' . (int)$propId . ')',
            ['IBLOCK_ELEMENT_ID']
        )
    )
    ->addSelect('MED_SERVICES_IDS')
    ->where('ELEMENT.NAME', $path) 
    ->fetchObject(); 

$medservices = null;

if ($doctor && $doctor->get('MED_SERVICES_IDS')) {
    $ids = array_filter(array_map('intval', explode(',', $doctor->get('MED_SERVICES_IDS'))));
    
    if (!empty($ids)) {
        $medservices = MedservicesPropertyValuesTable::query()
            ->addSelect('ELEMENT.NAME')
            ->addSelect('IBLOCK_ELEMENT_ID')
            ->whereIn('IBLOCK_ELEMENT_ID', $ids) 
            ->fetchCollection();
    }
}
?>

<?php if ($doctor): ?>
    <div class="doctor-detail">
        <h1>
            <?= $doctor->getLastName() ?>
            <?= $doctor->getFirstName() ?>
            <?= $doctor->getMiddleName() ?>
        </h1>

        <div class="med-services">
            <span>Процедуры:</span>
            <ul>
                <?php if ($medservices && $medservices->count() > 0): ?>
                    <?php foreach ($medservices as $medservice): ?>
                        <li><?= $medservice->getElement()->getName() ?></li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li>Процедуры не назначены</li>
                <?php endif; ?>
            </ul>
        </div>

        <a href="/doctors/">← Назад к списку врачей</a>
    </div>
<?php else: ?>
    <div class="doctor-not-found">
        <h1>Врач не найден</h1>
        <p>Такого врача нет в базе.</p>
        <a href="/doctors/">← Вернуться к списку врачей</a>
    </div>
<?php endif; ?>