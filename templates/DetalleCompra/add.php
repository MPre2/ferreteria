<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\DetalleCompra $detalleCompraEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Menu') ?></h4>
            <?= $this->Html->link(__('List Detalle Compra'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="detalleCompra form content">
            <?= $this->Form->create($detalleCompraEntity) ?>
            <fieldset>
                <legend><?= __('Detalle Compra') ?></legend>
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
