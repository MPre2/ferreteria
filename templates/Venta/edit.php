<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Ventum $ventum
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Menu') ?></h4>
            <?= $this->Form->postLink(
                __('Eliminar'),
                ['action' => 'delete', $ventum->id_venta],
                ['confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $ventum->id_venta), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('Listar'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="venta form content">
            <?= $this->Form->create($ventum) ?>
            <fieldset>
                <legend><?= __('Editar') ?></legend>
                <?php
                    echo $this->Form->control('numero_factura');
                    echo $this->Form->control('fecha_hora');
                    echo $this->Form->control('id_cliente');
                    echo $this->Form->control('forma_pago');
                    echo $this->Form->control('monto_total');
                    echo $this->Form->control('cae_afip');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Enviar')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
