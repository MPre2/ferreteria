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
            <?= $this->Html->link(__('Listar compras'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="compra form content">
            <?= $this->Form->create($compraEntity) ?>
            <fieldset>
                <legend><?= __('Compra') ?></legend>
                <?php
                    echo $this->Form->control('id_proveedor');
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
