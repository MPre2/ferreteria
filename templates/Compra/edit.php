<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Compra $compraEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Menu') ?></h4>
            <?= $this->Form->postLink(
                __('Eliminar'),
                ['action' => 'delete', $compraEntity->id_compra],
                ['confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $compraEntity->id_compra), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Compra'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="compra form content">
            <?= $this->Form->create($compraEntity) ?>
            <fieldset>
                <legend><?= __('Edit Compra') ?></legend>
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
