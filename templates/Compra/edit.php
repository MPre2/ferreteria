<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Compra $compraEntity
 * @var string|null $currentRole
 */

use App\Security\AccessControl;

$canDelete = AccessControl::canAccess($currentRole ?? null, 'Compra', 'delete');
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Menu') ?></h4>
            <?php if ($canDelete) : ?>
                <?= $this->Form->postLink(
                    __('Eliminar'),
                    ['action' => 'delete', $compraEntity->id_compra],
                    ['confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $compraEntity->id_compra), 'class' => 'side-nav-item']
                ) ?>
            <?php endif; ?>
            <?= $this->Html->link(__('Listar compras'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="compra form content">
            <?= $this->Form->create($compraEntity) ?>
            <fieldset>
                <legend><?= __('Editar compra') ?></legend>
                <?php                
                    echo $this->Form->control('id_proveedor', [
                        'options' => $proveedores,
                        'empty' => '-- Seleccione un proveedor --',
                        'label' => 'Proveedor',
                    ]);
                    echo $this->Form->control('numero_remito');
                    echo $this->Form->control('fecha_emision');
                    echo $this->Form->control('monto_total');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Enviar')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
