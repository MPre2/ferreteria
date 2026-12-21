<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Producto $productoEntity
 * @var string|null $currentRole
 */

use App\Security\AccessControl;

$canDelete = AccessControl::canAccess($currentRole ?? null, 'Producto', 'delete');
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Menu') ?></h4>
            <?php if ($canDelete) : ?>
                <?= $this->Form->postLink(
                    __('Eliminar'),
                    ['action' => 'delete', $productoEntity->id_producto],
                    ['confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $productoEntity->id_producto), 'class' => 'side-nav-item']
                ) ?>
            <?php endif; ?>
            <?= $this->Html->link(__('List Producto'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="producto form content">
            <?= $this->Form->create($productoEntity) ?>
            <fieldset>
                <legend><?= __('Edit Producto') ?></legend>
                <?php
                    echo $this->Form->control('codigo_barras');
                    echo $this->Form->control('descripcion');
                    echo $this->Form->control('precio_costo');
                    echo $this->Form->control('precio_venta');
                    echo $this->Form->control('stock_actual');
                    echo $this->Form->control('stock_minimo');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Enviar')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
