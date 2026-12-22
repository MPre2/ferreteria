<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\CuentaCorriente $cuentaCorrienteEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Menu') ?></h4>
            <?= $this->Form->postLink(
                __('Eliminar'),
                ['action' => 'delete', $cuentaCorrienteEntity->id_movimiento_cc],
                ['confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $cuentaCorrienteEntity->id_movimiento_cc), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('Listar cuentas corrientes'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="cuentaCorriente form content">
            <?= $this->Form->create($cuentaCorrienteEntity) ?>
            <fieldset>
                <legend><?= __('Editar cuenta corriente') ?></legend>
                <?php
                    echo $this->Form->control('id_cliente');
                    echo $this->Form->control('fecha_hora');
                    echo $this->Form->control('tipo_movimiento');
                    echo $this->Form->control('monto');
                    echo $this->Form->control('saldo_resultante');
                    echo $this->Form->control('id_venta');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Enviar')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
