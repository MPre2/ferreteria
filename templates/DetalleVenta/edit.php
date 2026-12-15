<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\DetalleVentum $detalleVentum
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Menu') ?></h4>
            <?= $this->Form->postLink(
                __('Eliminar'),
                ['action' => 'delete', $detalleVentum->id_detalle_venta],
                ['confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $detalleVentum->id_detalle_venta), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Detalle Venta'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="detalleVenta form content">
            <?= $this->Form->create($detalleVentum) ?>
            <fieldset>
                <legend><?= __('Edit Detalle Venta') ?></legend>
                <?php
                    echo $this->Form->control('id_venta');
                    echo $this->Form->control('id_producto');
                    echo $this->Form->control('cantidad');
                    echo $this->Form->control('precio_unitario');
                    echo $this->Form->control('subtotal');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Enviar')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
