<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\DetalleCompra $detalleCompraEntity
 * @var string|null $currentRole
 */

use App\Security\AccessControl;

$canDelete = AccessControl::canAccess($currentRole ?? null, 'DetalleCompra', 'delete');
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Menu') ?></h4>
            <?php if ($canDelete) : ?>
                <?= $this->Form->postLink(
                    __('Eliminar'),
                    ['action' => 'delete', $detalleCompraEntity->id_detalle_compra],
                    ['confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $detalleCompraEntity->id_detalle_compra), 'class' => 'side-nav-item']
                ) ?>
            <?php endif; ?>
            <?= $this->Html->link(__('List Detalle Compra'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="detalleCompra form content">
            <?= $this->Form->create($detalleCompraEntity) ?>
            <fieldset>
                <legend><?= __('Edit Detalle Compra') ?></legend>
                <?php
                    echo $this->Form->control('id_compra');
                    echo $this->Form->control('id_producto');
                    echo $this->Form->control('cantidad');
                    echo $this->Form->control('precio_costo_unitario');
                    echo $this->Form->control('subtotal');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Enviar')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
