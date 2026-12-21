<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Proveedor $proveedorEntity
 * @var string|null $currentRole
 */

use App\Security\AccessControl;

$canDelete = AccessControl::canAccess($currentRole ?? null, 'Proveedor', 'delete');
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Menu') ?></h4>
            <?php if ($canDelete) : ?>
                <?= $this->Form->postLink(
                    __('Eliminar'),
                    ['action' => 'delete', $proveedorEntity->id_proveedor],
                    ['confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $proveedorEntity->id_proveedor), 'class' => 'side-nav-item']
                ) ?>
            <?php endif; ?>
            <?= $this->Html->link(__('List Proveedor'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="proveedor form content">
            <?= $this->Form->create($proveedorEntity) ?>
            <fieldset>
                <legend><?= __('Edit Proveedor') ?></legend>
                <?php
                    echo $this->Form->control('razon_social');
                    echo $this->Form->control('cuit');
                    echo $this->Form->control('telefono');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Enviar')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
