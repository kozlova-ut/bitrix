<?php

use App\Models\Lists\DoctorsPropertyValuesTable;

$doctors = DoctorsPropertyValuesTable::query()
    ->addSelect('ELEMENT.NAME')
    ->addSelect('LAST_NAME')
    ->addSelect('FIRST_NAME')
    ->addSelect('MIDDLE_NAME')
    ->addSelect('IBLOCK_ELEMENT_ID')
    ->setOrder(['ELEMENT.NAME' => 'ASC'])
    ->fetchCollection();
?>

<?php if (!empty($doctors)): ?>
    <ul class="doctors-list">
        <?php foreach ($doctors as $doctor): ?>
            <li class="doctors-item">
                <a href="/doctors/<?= $doctor->getElement()->getName() ?>">
                    <?= $doctor->getLastName() ?>
                    <?= $doctor->getFirstName() ?>
                    <?= $doctor->getMiddleName() ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>Врачи не найдены</p>
<?php endif; ?>